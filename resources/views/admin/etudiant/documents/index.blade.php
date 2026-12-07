@extends('layouts.app')
@section('title', 'Documents de ' . $student->prenom . ' ' . $student->nom)
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Documents de l'Élève</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.etudiant.index') }}">Élèves</a></li>
            <li><a href="{{ route('admin.etudiant.show', $student->id) }}">{{ $student->prenom }} {{ $student->nom }}</a></li>
            <li>Documents</li>
        </ul>
    </div>

    <!-- Student Context Banner -->
    <div class="doc-student-banner mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between" style="gap: 16px;">
            <div class="d-flex align-items-center" style="gap: 16px;">
                @if($student->photo)
                    <img src="{{ Storage::disk('public')->url($student->photo) }}" alt="{{ $student->prenom }}"
                        style="width: 62px; height: 62px; object-fit: cover; border-radius: 14px; border: 3px solid rgba(255,255,255,0.28); flex-shrink: 0;">
                @else
                    <div style="width: 62px; height: 62px; border-radius: 14px; background: rgba(255,255,255,0.16); border: 3px solid rgba(255,255,255,0.28); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 22px; flex-shrink: 0;">
                        {{ strtoupper(substr($student->prenom, 0, 1)) }}{{ strtoupper(substr($student->nom, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h4 class="text-white mb-1" style="font-size: 20px; font-weight: 800;">
                        {{ $student->prenom }} {{ $student->nom }}
                    </h4>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <span class="doc-banner-pill">
                            <i class="fas fa-fingerprint"></i> {{ $student->matricule ?? '—' }}
                        </span>
                        <span class="doc-banner-pill">
                            <i class="fas fa-folder-open"></i> {{ $documents->count() }} document(s)
                        </span>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.etudiant.show', $student->id) }}" class="doc-back-btn">
                <i class="fas fa-arrow-left"></i> Retour au dossier
            </a>
        </div>
    </div>

    <div class="row gutters-20">
        <!-- Left Column: Upload Form -->
        <div class="col-xl-4 col-lg-5 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3><i class="fas fa-cloud-upload-alt text-primary mr-2"></i>Ajouter un document</h3>
                            <p class="sa-subtitle">PDF, images ou documents Word (max 5 Mo)</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.etudiant.documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">

                        <div class="form-group mb-3">
                            <label class="doc-form-label">Titre du document <span class="text-danger">*</span></label>
                            <input type="text" name="titre" value="{{ old('titre') }}" placeholder="Ex: Acte de naissance"
                                class="form-control doc-form-input" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="doc-form-label">Catégorie / Type</label>
                            <input type="text" name="type" value="{{ old('type') }}" list="doc-types"
                                placeholder="Ex: Officiel, Médical..." class="form-control doc-form-input">
                            <datalist id="doc-types">
                                <option value="Acte de naissance">
                                <option value="Bulletin précédent">
                                <option value="Certificat médical">
                                <option value="Pièce d'identité">
                                <option value="Attestation de transfert">
                                <option value="Autre">
                            </datalist>
                        </div>

                        <div class="form-group mb-4">
                            <label class="doc-form-label">Fichier <span class="text-danger">*</span></label>
                            <input type="file" name="document" id="doc-file-input" class="d-none"
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                            <div id="doc-dropzone" class="doc-dropzone" onclick="document.getElementById('doc-file-input').click()">
                                <div class="doc-dropzone-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <div id="doc-dropzone-title" style="font-weight: 700; color: #1e293b; font-size: 14px;">
                                    Cliquer ou déposer un fichier ici
                                </div>
                                <div id="doc-dropzone-sub" style="font-size: 12.5px; color: #64748b; margin-top: 4px;">
                                    Formats acceptés : PDF, JPG, PNG, DOC, DOCX
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark w-100"
                            style="border-radius: 10px; font-weight: 700; padding: 12px 20px; border: none; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-cloud-upload-alt"></i> Enregistrer le document
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Documents Table -->
        <div class="col-xl-8 col-lg-7 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3>Pièces du dossier</h3>
                            <p class="sa-subtitle">{{ $documents->count() }} document(s) enregistré(s)</p>
                        </div>
                        @if($documents->isNotEmpty())
                            <div style="min-width: 220px; flex: 0 1 260px;">
                                <input type="text" id="docSearch" placeholder="Filtrer par titre ou type..."
                                    class="form-control doc-form-input" style="height: 38px !important; font-size: 13px;">
                            </div>
                        @endif
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>Document</th>
                                    <th>Catégorie</th>
                                    <th>Format & Taille</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="docTableBody">
                                @forelse($documents as $doc)
                                    @php
                                        $ext = strtolower((string) $doc->file_type);
                                        $isPreviewable = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true);
                                        [$iconClass, $iconBg, $iconColor, $formatBadge] = match(true) {
                                            $ext === 'pdf' => ['fas fa-file-pdf', '#fef2f2', '#dc2626', 'sa-badge-danger'],
                                            in_array($ext, ['jpg', 'jpeg', 'png'], true) => ['fas fa-file-image', '#ecfdf5', '#059669', 'sa-badge-success'],
                                            in_array($ext, ['doc', 'docx'], true) => ['fas fa-file-word', '#eff6ff', '#2563eb', 'sa-badge-info'],
                                            default => ['fas fa-file-alt', '#f1f5f9', '#475569', 'sa-badge-muted'],
                                        };
                                        $sizeLabel = $doc->file_size >= 1048576
                                            ? number_format($doc->file_size / 1048576, 2, ',', ' ') . ' Mo'
                                            : number_format($doc->file_size / 1024, 1, ',', ' ') . ' Ko';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="width: 40px; height: 40px; border-radius: 10px; background: {{ $iconBg }}; color: {{ $iconColor }}; display: flex; align-items: center; justify-content: center; font-size: 17px; margin-right: 12px; flex-shrink: 0;">
                                                    <i class="{{ $iconClass }}"></i>
                                                </div>
                                                <div>
                                                    <div style="font-weight: 700; color: #1e293b; font-size: 14px;">{{ $doc->titre }}</div>
                                                    <div style="font-size: 12px; color: #64748b;">
                                                        Ajouté le {{ $doc->created_at?->format('d/m/Y') ?? '—' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($doc->type)
                                                <span class="sa-badge sa-badge-muted">{{ $doc->type }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="sa-badge {{ $formatBadge }}">{{ strtoupper($doc->file_type) }}</span>
                                            <span style="font-size: 12.5px; color: #64748b; margin-left: 6px;">{{ $sizeLabel }}</span>
                                        </td>
                                        <td class="text-right">
                                            <div class="sa-actions">
                                                @if($isPreviewable && $doc->file_path)
                                                    <a href="{{ Storage::disk('public')->url($doc->file_path) }}" target="_blank"
                                                        class="sa-action-btn sa-action-view" title="Aperçu">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.etudiant.documents.download', $doc->id) }}"
                                                    class="sa-action-btn sa-action-edit" title="Télécharger">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <form action="{{ route('admin.etudiant.documents.destroy', $doc->id) }}" method="POST"
                                                    onsubmit="return confirm('Supprimer ce document ?')" style="margin: 0; display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sa-empty">
                                            <i class="fas fa-folder-open"></i>
                                            Aucun document enregistré pour cet élève.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .doc-student-banner {
            background: linear-gradient(135deg, #042954 0%, #1e40af 60%, #4f46e5 100%);
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 12px 26px rgba(4, 41, 84, 0.14);
        }
        .doc-banner-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .doc-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #1e3a8a !important;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.15s ease;
        }
        .doc-back-btn:hover { transform: translateY(-1px); }

        .doc-form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 6px;
        }
        .doc-form-input {
            height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            font-size: 14px !important;
            color: #1e293b !important;
            padding: 8px 14px !important;
        }
        .doc-form-input:focus {
            background: #fff !important;
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.14) !important;
        }

        .doc-dropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            background: #f8fafc;
            padding: 24px 16px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
        .doc-dropzone:hover,
        .doc-dropzone.is-dragover {
            border-color: #4f46e5;
            background: #eef2ff;
        }
        .doc-dropzone-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 10px;
            border-radius: 12px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var fileInput = document.getElementById('doc-file-input');
            var dropzone = document.getElementById('doc-dropzone');
            var titleEl = document.getElementById('doc-dropzone-title');
            var subEl = document.getElementById('doc-dropzone-sub');

            function updateFileInfo(file) {
                if (!file) return;
                var size = file.size >= 1048576
                    ? (file.size / 1048576).toFixed(2) + ' Mo'
                    : (file.size / 1024).toFixed(1) + ' Ko';
                titleEl.textContent = file.name;
                subEl.textContent = 'Fichier sélectionné (' + size + ')';
                dropzone.style.borderColor = '#10b981';
                dropzone.style.background = '#ecfdf5';
            }

            if (fileInput) {
                fileInput.addEventListener('change', function () {
                    updateFileInfo(this.files[0]);
                });
            }

            if (dropzone && fileInput) {
                ['dragenter', 'dragover'].forEach(function (evt) {
                    dropzone.addEventListener(evt, function (e) {
                        e.preventDefault();
                        dropzone.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(function (evt) {
                    dropzone.addEventListener(evt, function (e) {
                        e.preventDefault();
                        dropzone.classList.remove('is-dragover');
                    });
                });
                dropzone.addEventListener('drop', function (e) {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                        fileInput.files = e.dataTransfer.files;
                        updateFileInfo(e.dataTransfer.files[0]);
                    }
                });
            }

            var searchInput = document.getElementById('docSearch');
            var tableBody = document.getElementById('docTableBody');
            if (searchInput && tableBody) {
                searchInput.addEventListener('keyup', function () {
                    var filter = this.value.toLowerCase();
                    Array.from(tableBody.rows).forEach(function (row) {
                        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
                    });
                });
            }
        });
    </script>
    @endpush

@endsection
