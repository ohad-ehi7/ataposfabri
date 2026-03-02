@extends('admin.layouts.app')
@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .emoji-picker {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 8px;
        }
        .emoji-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s;
        }
        .emoji-btn:hover {
            background: #e9ecef;
            transform: scale(1.1);
        }
        .emoji-container {
            margin-top: 5px;
        }
        /* Style personnalisé pour Summernote */
        .note-editor.note-frame {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }
        .note-editor.note-frame .note-toolbar {
            background-color: #f8f9fa;
            border-bottom: 1px solid #ced4da;
            padding: 0.5rem;
        }
        .note-editor.note-frame .note-statusbar {
            background-color: #f8f9fa;
            border-top: 1px solid #ced4da;
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>Company Settings</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ol>
        </nav>
    </div>

    <section class="section mt-8">
        <div class="row ">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="card border-0 shadow">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-building me-2"></i>Company Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form
                            action="{{ isset($setting) ? route('admin.settings.updateSetting') : route('admin.settings.addSetting') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if (isset($setting))
                                @method('PUT')
                            @endif

                            <div class="row mb-4">
                                <label for="company_name" class="col-sm-3 col-form-label fw-bold ">Company Name <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text bg-secondary text-white">
                                            <i class="fas fa-signature"></i>
                                        </span>
                                        <input type="text" class="form-control" id="company_name" name="company_name"
                                            value="{{ old('company_name', $setting->company_name ?? '') }}" required>
                                    </div>
                                    @error('company_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="company_email" class="col-sm-3 col-form-label fw-bold ">Email <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text bg-secondary text-white">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" id="company_email" name="company_email"
                                            value="{{ old('company_email', $setting->company_email ?? '') }}" required>
                                    </div>
                                    @error('company_email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="company_phone" class="col-sm-3 col-form-label fw-bold">Phone <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text bg-secondary text-white">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                        <input type="text" class="form-control" id="company_phone" name="company_phone"
                                            value="{{ old('company_phone', $setting->company_phone ?? '') }}" required>
                                    </div>
                                    @error('company_phone')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="company_address" class="col-sm-3 col-form-label fw-bold ">Address <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text bg-secondary text-white">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </span>
                                        <input type="text" class="form-control" id="company_address"
                                            name="company_address"
                                            value="{{ old('company_address', $setting->company_address ?? '') }}" required>
                                    </div>
                                    @error('company_address')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="logo" class="col-sm-3 col-form-label fw-bold ">Company Logo</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <input class="form-control " type="file" id="logo" name="logo">
                                    </div>
                                    @if (isset($setting) && $setting->logo)
                                        <div class="mt-3 d-flex align-items-center">
                                            <img src="{{ asset('assets/img/setting/' . $setting->logo) }}" alt="Logo"
                                                width="120" class="img-thumbnail me-3">

                                        </div>
                                    @endif
                                    
                                        <div class="mt-3">
                                            <button type="button" class="btn btn-danger btn-sm" id="deleteLogoBtn">
                                                <i class="fas fa-trash-alt me-1"></i> Supprimer le logo
                                            </button>
                                        </div>
                                    

                                    @error('logo')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="company_description" class="col-sm-3 col-form-label fw-bold">Description
                                    (Slogan)</label>
                                <div class="col-sm-9">
                                    <div class="emoji-container">
                                        <div class="emoji-picker">
                                            <button type="button" class="emoji-btn" data-emoji="😊">😊</button>
                                            <button type="button" class="emoji-btn" data-emoji="🚀">🚀</button>
                                            <button type="button" class="emoji-btn" data-emoji="💼">💼</button>
                                            <button type="button" class="emoji-btn" data-emoji="🏢">🏢</button>
                                            <button type="button" class="emoji-btn" data-emoji="⭐">⭐</button>
                                            <button type="button" class="emoji-btn" data-emoji="👍">👍</button>
                                            <button type="button" class="emoji-btn" data-emoji="❤️">❤️</button>
                                            <button type="button" class="emoji-btn" data-emoji="🔥">🔥</button>
                                        </div>
                                    </div>
                                    <textarea class="form-control" id="company_description" name="company_description" rows="4">{{ old('company_description', $setting->company_description ?? '') }}</textarea>
                                    @error('company_description')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>
                                    {{ isset($setting) ? 'Update Setting' : 'Save Setting' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <!-- Inclure les bibliothèques JavaScript -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/dataTablesCustom.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <script>
        // -----------------------  DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        $(document).ready(function() {
            // Initialiser Summernote
            $('#company_description').summernote({
                height: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Helvetica', 'Impact', 'Tahoma', 'Times New Roman', 'Verdana'],
                fontNamesIgnoreCheck: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Helvetica', 'Impact', 'Tahoma', 'Times New Roman', 'Verdana']
            });

            // Gestion des émojis
            const emojiButtons = document.querySelectorAll('.emoji-btn');
            
            emojiButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const emoji = this.getAttribute('data-emoji');
                    // Insérer l'émoji dans Summernote
                    $('#company_description').summernote('insertText', emoji);
                });
            });

            $('#deleteLogoBtn').on('click', function() {
                Swal.fire({
                    title: 'Supprimer le logo ?',
                    text: 'Cette action est irréversible.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.settings.deleteLogo') }}",
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Supprimé!', response.message, 'success')
                                        .then(() => {
                                            location.reload();
                                        });
                                }
                            },
                            error: function() {
                                Swal.fire('Erreur', 'Impossible de supprimer le logo.',
                                    'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection