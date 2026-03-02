<?php

namespace App\Http\Controllers;

use App\Http\Requests\BackupRequest;
use App\Models\Backup;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDO;
use PDOException;


class BackupController extends Controller
{
    public function index()
    {
        $allBackup = Backup::orderBy('created_at', 'desc')->get();
        return view('admin.backup.backup')->with('allBackup', $allBackup);
    }

    /**
     * Crée un backup SQL complet de toutes les tables de la base de données
     */
    public function createBackup()
{
    try {
        $database = config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        
        $backupContent = $this->exportDatabase($host, $username, $password, $database);
        
        if (empty($backupContent)) {
            throw new Exception('Aucune donnée à exporter');
        }
        
        // Vérifier que le contenu contient des INSERT
        if (strpos($backupContent, 'INSERT INTO') === false) {
            Log::warning('Attention: Aucune instruction INSERT trouvée dans le backup');
            // Continuer quand même car certaines tables peuvent être vides
        }
        
        // Compter le nombre d'insertions
        $insertCount = substr_count($backupContent, 'INSERT INTO');
        Log::info("Nombre d'instructions INSERT générées: " . $insertCount);
        
        $backupFileName = 'backup_' . $database . '_' . date('Y-m-d_H-i-s') . '.sql';
        
        $insertLastBackup = $this->insertLastBackup($backupFileName);
        
        if ($insertLastBackup) {
            $backupPath = storage_path('app/backups/' . $backupFileName);
            if (!file_exists(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }
            file_put_contents($backupPath, $backupContent);
            
            Log::info('Backup créé avec succès!');
            session()->flash('success', "Backup créé avec succès! ($insertCount insertions)");
            
            return response()->streamDownload(function () use ($backupContent) {
                echo $backupContent;
            }, $backupFileName, [
                'Content-Type' => 'application/sql',
                'Content-Disposition' => 'attachment; filename="' . $backupFileName . '"'
            ]);
        } else {
            throw new Exception('Erreur lors de la sauvegarde du nom du backup');
        }
        
    } catch (Exception $e) {
        Log::error('Erreur backup: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Échec de la création du backup: ' . $e->getMessage());
    }
}
    
    /**
     * Exporte toute la base de données en SQL
     */
    private function exportDatabase($host, $username, $password, $database)
{
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            throw new Exception("Aucune table trouvée dans la base de données '$database'");
        }
        
        $sql = "-- Base de données: `" . $database . "`\n";
        $sql .= "-- Date de création: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- PHP Version: " . phpversion() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sql .= "SET AUTOCOMMIT = 0;\n";
        $sql .= "START TRANSACTION;\n";
        $sql .= "SET time_zone = \"+00:00\";\n\n";
        
        foreach ($tables as $table) {
            Log::info("Export de la table: " . $table);
            
            // Structure de la table
            $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
            $sql .= "\n-- Structure de la table `$table`\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createTable['Create Table'] . ";\n\n";
            
            // Compter le nombre total de lignes
            $countQuery = $pdo->query("SELECT COUNT(*) FROM `$table`");
            $totalRows = $countQuery->fetchColumn();
            
            if ($totalRows > 0) {
                $sql .= "-- Données de la table `$table` ($totalRows lignes)\n";
                
                // Exporter par lots de 1000 lignes pour éviter les problèmes de mémoire
                $offset = 0;
                $limit = 1000;
                
                while ($offset < $totalRows) {
                    $stmt = $pdo->query("SELECT * FROM `$table` LIMIT $offset, $limit");
                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($rows as $row) {
                        $columns = array_keys($row);
                        $values = array_values($row);
                        
                        foreach ($values as &$value) {
                            if ($value === null) {
                                $value = 'NULL';
                            } else {
                                $value = $pdo->quote($value);
                            }
                        }
                        
                        $sql .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
                    }
                    
                    $offset += $limit;
                    
                    // Libérer la mémoire
                    unset($rows);
                }
                $sql .= "\n";
            }
        }
        
        $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
        $sql .= "COMMIT;\n";
        
        return $sql;
        
    } catch (PDOException $e) {
        Log::error('Erreur PDO: ' . $e->getMessage());
        throw new Exception('Erreur de connexion à la base de données: ' . $e->getMessage());
    }
}

    public function restoreBackup(BackupRequest $request)
    {
        try {
            $validatedData = $request->validated();
            $backupFile = $request->file('restoreFile');
            
            Log::info('Fichier de restauration: ' . $backupFile->getClientOriginalName());
            
            // Lire le contenu SQL
            $sqlContent = file_get_contents($backupFile->getPathname());
            
            if (empty($sqlContent)) {
                throw new Exception('Le fichier de backup est vide');
            }
            
            // Exécuter la restauration
            DB::beginTransaction();
            
            // Désactiver les contraintes de clés étrangères
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            
            // Exécuter les requêtes SQL
            DB::unprepared($sqlContent);
            
            // Réactiver les contraintes
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            
            DB::commit();
            
            return redirect()->back()->with('success', 'Base de données restaurée avec succès!');
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur restauration: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Échec de la restauration: ' . $e->getMessage());
        }
    }

    public function insertLastBackup($backupName)
    {
        try {
            $backup = new Backup();
            $backup->backup_name = $backupName;
            $backup->save();
            
            return true;
        } catch (Exception $e) {
            Log::error('Erreur sauvegarde nom backup: ' . $e->getMessage());
            return false;
        }
    }
	public function deleteBackup($id)
{
    try {
        // Récupérer le backup
        $backup = Backup::findOrFail($id);
        $backupName = $backup->backup_name;
        
        // Chemin du fichier
        $backupPath = storage_path('app/backups/' . $backupName);
        
        // Supprimer le fichier physique s'il existe
        if (file_exists($backupPath)) {
            unlink($backupPath);
            Log::info('Fichier backup supprimé: ' . $backupName);
        }
        
        // Supprimer l'enregistrement de la base de données
        $backup->delete();
        
        return response()->json([
            'success' => 'Backup "' . $backupName . '" supprimé avec succès!'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur suppression backup: ' . $e->getMessage());
        return response()->json([
            'error' => 'Échec de la suppression du backup: ' . $e->getMessage()
        ], 500);
    }
}
public function downloadBackup($id)
{
    try {
        // Récupérer le backup
        $backup = Backup::findOrFail($id);
        $backupName = $backup->backup_name;
        
        // Chemin du fichier
        $backupPath = storage_path('app/backups/' . $backupName);
        
        // Vérifier si le fichier existe
        if (!file_exists($backupPath)) {
            throw new Exception('Le fichier de backup n\'existe pas sur le serveur');
        }
        
        // Lire le contenu du fichier
        $backupContent = file_get_contents($backupPath);
        
        if (empty($backupContent)) {
            throw new Exception('Le fichier de backup est vide');
        }
        
        // Compter le nombre d'insertions pour information
        $insertCount = substr_count($backupContent, 'INSERT INTO');
        
        Log::info('Téléchargement du backup: ' . $backupName . ' (' . $insertCount . ' insertions)');
        
        // Retourner le fichier en téléchargement
        return response()->streamDownload(function () use ($backupContent) {
            echo $backupContent;
        }, $backupName, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $backupName . '"'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur téléchargement backup: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Échec du téléchargement: ' . $e->getMessage());
    }
}
}