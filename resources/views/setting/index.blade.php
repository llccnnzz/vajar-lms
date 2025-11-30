@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="col-md-7">
        {{-- <div class="card shadow-sm mb-3">
            <div class="card-body"> --}}
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#general" role="tab" aria-selected="true">
                    <span class="d-block "><i class="dripicons-home"></i></span>
                    <span class="d-none d-sm-block">General</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#image" role="tab" aria-selected="false">
                    <span class="d-block "><i class=" dripicons-photo-group"></i></span>
                    <span class="d-none d-sm-block">Image</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#config" role="tab" aria-selected="false">
                    <span class="d-block"><i class="dripicons-gear"></i></span>
                    <span class="d-none d-sm-block">Config</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#update" role="tab" aria-selected="false">
                    <span class="d-block"><i class="dripicons-folder"></i></span>
                    <span class="d-none d-sm-block">Update</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#plugin" role="tab" aria-selected="false">
                    <span class="d-block"><i class="dripicons-meter"></i></span>
                    <span class="d-none d-sm-block">Plugin</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#menulabels" role="tab" aria-selected="false">
                    <span class="d-block"><i class="dripicons-menu"></i></span>
                    <span class="d-none d-sm-block">Update Menu's Name</span>
                </a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="general" role="tabpanel">
                <h5 class="mb-0 mt-3">General Settings</h5>
                <p>Pengaturan dasar untuk aplikasi anda ada di sini.</p>
                <div class="list-group mb-5">
                    @foreach ($settingsGrouped['General'] as $settingGeneral)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong class="mb-2">{{ $settingGeneral->label }}</strong>
                                    <p class="text-muted mb-0">
                                        {{ $settingGeneral->value . ' ' . $settingGeneral->display_suffix }}</p>
                                </div>
                                @can('update-settings')
                                    <div class="col-auto">
                                        <a href="{{ route('settings.edit', ['setting' => hashId($settingGeneral->id)]) }}"
                                            class="setting-next-link" data-toggle="ajax">
                                            <i class="dripicons-chevron-right setting-next-arrow text-secondary"></i>
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="image" role="tabpanel">
                <h5 class="mb-0 mt-3">Image Setting</h5>
                <p>Pengaturan gambar aplikasi anda ada di sini.</p>
                <div class="list-group mb-5">
                    @foreach ($settingsGrouped['Image'] as $settingImage)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong class="mb-2">{{ $settingImage->label }}</strong>
                                    <p class="text-muted mb-0">
                                        {{ $settingImage->value . ' ' . $settingImage->display_suffix }}</p>
                                </div>
                                @can('update-settings')
                                    <div class="col-auto">
                                        <a href="{{ route('settings.edit', ['setting' => hashId($settingImage->id)]) }}"
                                            class="setting-next-link" data-toggle="ajax">
                                            <i class="dripicons-chevron-right setting-next-arrow text-secondary"></i>
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="config" role="tabpanel">
                <h5 class="mb-0 mt-3">Configuration Setting</h5>
                <p>Pengaturan konfigurasi aplikasi anda ada di sini.</p>
                <div class="list-group mb-5">
                    @foreach ($settingsGrouped['Config'] as $settingConfig)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong class="mb-2">{{ $settingConfig->label }}</strong>
                                    <p class="text-muted mb-0">
                                        {{ ($settingConfig->value == 'N' ? 'Disabled' : 'Enabled') . ' ' . $settingConfig->display_suffix }}
                                    </p>
                                </div>
                                <div class="col-auto">
                                    <div class="custom-control custom-checkbox">
                                        @can('update-settings')
                                            <input type="checkbox" id="maintenanceMode" class="boolean-setting"
                                                data-id="{{ hashId($settingConfig->id) }}" switch="none"
                                                {{ $settingConfig->value === 'Y' ? 'checked' : '' }}>
                                            <label for="maintenanceMode" data-on-label="On" data-off-label="Off"></label>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="update" role="tabpanel">
                <h5 class="mb-0 mt-3">Update Aplikasi</h5>
                <p>Anda bisa melakukan update aplikasi pada halaman ini.</p>
                <div class="list-group mb-5 mt-3">
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-alert-outline me-2"></i>
                        <strong>Info!</strong> Fitur ini akan seger hadir.
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="plugin" role="tabpanel">
                <h5 class="mb-0 mt-3">Plugin</h5>
                <p>Anda bisa menambahkan plugin aplikasi pada halaman ini.</p>
                <div class="list-group mb-5 mt-3">
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-alert-outline me-2"></i>
                        <strong>Info!</strong> Fitur ini akan seger hadir.
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="menulabels" role="tabpanel">
                <h5 class="mb-0 mt-3">Update Menu's Name</h5>
                <p>Customize menu labels by editing their names. Leave custom name empty to use default name.</p>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-alert-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                <form action="{{ route('settings.menu-labels.update') }}" method="POST">
                    @csrf
                    
                    <!-- Nested Tabs for Admin and Teacher -->
                    <ul class="nav nav-pills nav-justified mt-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#admin-menus" role="tab">
                                <i class="mdi mdi-shield-account me-1"></i>
                                <span class="d-none d-sm-inline">Admin Menus</span>
                                <span class="d-sm-none">Admin</span>
                                <span class="badge bg-primary ms-1">{{ count($adminMenuLabels) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#teacher-menus" role="tab">
                                <i class="mdi mdi-school me-1"></i>
                                <span class="d-none d-sm-inline">Teacher Classroom Menus</span>
                                <span class="d-sm-none">Teacher</span>
                                <span class="badge bg-success ms-1">{{ count($teacherMenuLabels) }}</span>
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3">
                        <!-- Admin Menus Tab -->
                        <div class="tab-pane active" id="admin-menus" role="tabpanel">
                            <div class="alert alert-info">
                                <i class="mdi mdi-information me-2"></i>
                                <strong>Admin Menus:</strong> Menu yang tampil di sidebar untuk Admin, termasuk Dashboard, Master Data, Library, E-Book, Presensi, dll.
                            </div>
                            
                            <div class="accordion" id="adminMenuAccordion">
                                @php
                                    $parentMenus = [
                                        'dashboard' => ['dashboard'],
                                        'master-data' => ['master-data', 'data-jabatan', 'data-jurusan', 'data-kelas', 'data-guru', 'data-siswa'],
                                        'pelajaran' => ['pelajaran', 'mata-pelajaran', 'tahun-ajaran'],
                                        'other-menus' => ['shift', 'kelas-siswa', 'course'],
                                        'e-library' => ['e-library', 'library-dashboard', 'kategori-buku', 'buku', 'peminjaman-buku', 'pengaturan-library'],
                                        'e-book' => ['e-book', 'ebook-dashboard', 'kategori-ebook', 'ebook', 'manajemen-akses-ebook', 'pengaturan-ebook'],
                                        'presensi-siswa' => ['presensi-siswa', 'presensi-kelas-ajar', 'presensi-sekolah'],
                                        'nilai-siswa' => ['nilai-siswa', 'nilai-semester'],
                                        'communication' => ['pengumuman', 'wa-gateway'],
                                        'management-users' => ['management-users', 'users', 'roles'],
                                        'settings' => ['settings', 'setup-aplikasi', 'setup-hari-libur'],
                                    ];
                                    
                                    $groupTitles = [
                                        'dashboard' => '🏠 Dashboard',
                                        'master-data' => '📊 Master Data',
                                        'pelajaran' => '📚 Pelajaran',
                                        'other-menus' => '⚙️ Other Menus',
                                        'e-library' => '📖 E-Library',
                                        'e-book' => '📱 E-Book',
                                        'presensi-siswa' => '✅ Presensi Siswa',
                                        'nilai-siswa' => '🏆 Nilai Siswa',
                                        'communication' => '💬 Communication',
                                        'management-users' => '👥 Management Users',
                                        'settings' => '⚙️ Settings',
                                    ];
                                    
                                    $groupIndex = 0;
                                @endphp
                                
                                @foreach($parentMenus as $groupKey => $slugs)
                                    @php
                                        $groupLabels = $adminMenuLabels->whereIn('slug', $slugs);
                                        if($groupLabels->isEmpty()) continue;
                                        $groupIndex++;
                                    @endphp
                                    
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{ $groupKey }}">
                                            <button class="accordion-button {{ $groupIndex > 1 ? 'collapsed' : '' }}" type="button" 
                                                    data-bs-toggle="collapse" data-bs-target="#collapse-{{ $groupKey }}" 
                                                    aria-expanded="{{ $groupIndex == 1 ? 'true' : 'false' }}">
                                                <strong>{{ $groupTitles[$groupKey] }}</strong>
                                                <span class="badge bg-secondary ms-2">{{ count($groupLabels) }}</span>
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $groupKey }}" class="accordion-collapse collapse {{ $groupIndex == 1 ? 'show' : '' }}" 
                                             data-bs-parent="#adminMenuAccordion">
                                            <div class="accordion-body p-0">
                                                <table class="table table-sm table-hover mb-0">
                                                    <tbody>
                                                        @foreach($groupLabels as $label)
                                                            <tr class="{{ $label->slug == $groupKey ? 'table-light' : '' }}">
                                                                <td width="5%" class="text-center">
                                                                    <small class="text-muted">#{{ $label->id }}</small>
                                                                </td>
                                                                <td width="35%" class="{{ $label->slug == $groupKey ? 'fw-bold' : 'ps-4' }}">
                                                                    @if($label->slug == $groupKey)
                                                                        <i class="mdi mdi-menu-right text-primary"></i>
                                                                    @else
                                                                        <i class="mdi mdi-subdirectory-arrow-right text-muted me-1"></i>
                                                                    @endif
                                                                    {{ $label->default_name }}
                                                                </td>
                                                                <td width="60%">
                                                                    <input type="text" 
                                                                           class="form-control form-control-sm" 
                                                                           name="custom_name[{{ $label->id }}]" 
                                                                           value="{{ $label->custom_name }}" 
                                                                           placeholder="Custom name (optional)">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Teacher Menus Tab -->
                        <div class="tab-pane" id="teacher-menus" role="tabpanel">
                            <div class="alert alert-success">
                                <i class="mdi mdi-information me-2"></i>
                                <strong>Teacher Classroom Menus:</strong> Menu yang tampil di sidebar saat Guru masuk ke dalam classroom.
                            </div>
                            
                            <div class="accordion" id="teacherMenuAccordion">
                                @php
                                    $teacherGroups = [
                                        'classroom-home' => ['home-classroom'],
                                        'classroom-tools' => ['video-conference', 'broadcast-wa', 'absensi-kelas'],
                                        'academic' => ['kompetensi-dasar', 'rpp', 'kejadian-siswa', 'materi-bahan-ajar', 'daftar-siswa-kelas'],
                                        'assessment' => ['ujian-tugas', 'penilaian-pengetahuan', 'penilaian-keterampilan', 'penilaian-semester', 'penilaian-quiz'],
                                        'quiz-monitor' => ['quiz', 'monitor-aktifitas'],
                                        'classroom-settings' => ['pengaturan-kelas', 'keluar-kelas'],
                                    ];
                                    
                                    $teacherGroupTitles = [
                                        'classroom-home' => '🏠 Home',
                                        'classroom-tools' => '📹 Communication Tools',
                                        'academic' => '📚 Academic Materials',
                                        'assessment' => '📝 Assessment & Grading',
                                        'quiz-monitor' => '🎯 Quiz & Monitoring',
                                        'classroom-settings' => '⚙️ Classroom Settings',
                                    ];
                                    
                                    $teacherGroupIndex = 0;
                                @endphp
                                
                                @foreach($teacherGroups as $groupKey => $slugs)
                                    @php
                                        $groupLabels = $teacherMenuLabels->whereIn('slug', $slugs);
                                        if($groupLabels->isEmpty()) continue;
                                        $teacherGroupIndex++;
                                    @endphp
                                    
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="teacher-heading-{{ $groupKey }}">
                                            <button class="accordion-button {{ $teacherGroupIndex > 1 ? 'collapsed' : '' }}" type="button" 
                                                    data-bs-toggle="collapse" data-bs-target="#teacher-collapse-{{ $groupKey }}" 
                                                    aria-expanded="{{ $teacherGroupIndex == 1 ? 'true' : 'false' }}">
                                                <strong>{{ $teacherGroupTitles[$groupKey] }}</strong>
                                                <span class="badge bg-success ms-2">{{ count($groupLabels) }}</span>
                                            </button>
                                        </h2>
                                        <div id="teacher-collapse-{{ $groupKey }}" class="accordion-collapse collapse {{ $teacherGroupIndex == 1 ? 'show' : '' }}" 
                                             data-bs-parent="#teacherMenuAccordion">
                                            <div class="accordion-body p-0">
                                                <table class="table table-sm table-hover mb-0">
                                                    <tbody>
                                                        @foreach($groupLabels as $label)
                                                            <tr class="{{ $label->slug == 'ujian-tugas' ? 'table-success' : '' }}">
                                                                <td width="5%" class="text-center">
                                                                    <small class="text-muted">#{{ $label->id }}</small>
                                                                </td>
                                                                <td width="35%" class="{{ $label->slug == 'ujian-tugas' ? 'fw-bold' : ($label->slug != 'ujian-tugas' && in_array($label->slug, ['penilaian-pengetahuan', 'penilaian-keterampilan', 'penilaian-semester', 'penilaian-quiz']) ? 'ps-4' : '') }}">
                                                                    @if($label->slug == 'ujian-tugas')
                                                                        <i class="mdi mdi-menu-right text-success"></i>
                                                                    @elseif(in_array($label->slug, ['penilaian-pengetahuan', 'penilaian-keterampilan', 'penilaian-semester', 'penilaian-quiz']))
                                                                        <i class="mdi mdi-subdirectory-arrow-right text-muted me-1"></i>
                                                                    @endif
                                                                    {{ $label->default_name }}
                                                                </td>
                                                                <td width="60%">
                                                                    <input type="text" 
                                                                           class="form-control form-control-sm" 
                                                                           name="custom_name[{{ $label->id }}]" 
                                                                           value="{{ $label->custom_name }}" 
                                                                           placeholder="Custom name (optional)">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    @can('update-settings')
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">
                                <i class="dripicons-checkmark me-2"></i> Update All Menu Labels
                            </button>
                            <button type="button" class="btn btn-warning waves-effect waves-light ms-2" data-bs-toggle="modal" data-bs-target="#resetMenuModal">
                                <i class="mdi mdi-refresh me-2"></i> Reset Menu Labels
                            </button>
                        </div>
                    @endcan
                </form>
            </div>
        </div>
        {{-- </div>
        </div> --}}
    </div>
    
    <!-- Reset Menu Labels Modal -->
    <div class="modal fade" id="resetMenuModal" tabindex="-1" aria-labelledby="resetMenuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-dark" id="resetMenuModalLabel">
                        <i class="mdi mdi-refresh me-2"></i>Reset Menu Labels
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="mdi mdi-alert me-2"></i>
                        <strong>Peringatan:</strong> Aksi ini akan menghapus semua custom name dan mengembalikan ke default name.
                    </div>
                    
                    <p class="mb-3">Pilih menu yang ingin di-reset:</p>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="admin" id="resetAdminCheck">
                        <label class="form-check-label" for="resetAdminCheck">
                            <i class="mdi mdi-shield-account text-primary me-1"></i>
                            <strong>Admin Menus</strong> ({{ count($adminMenuLabels) }} menus)
                        </label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="teacher" id="resetTeacherCheck">
                        <label class="form-check-label" for="resetTeacherCheck">
                            <i class="mdi mdi-school text-success me-1"></i>
                            <strong>Teacher Classroom Menus</strong> ({{ count($teacherMenuLabels) }} menus)
                        </label>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="resetAllCheck">
                        <label class="form-check-label fw-bold" for="resetAllCheck">
                            <i class="mdi mdi-check-all text-danger me-1"></i>
                            Reset Semua (Admin + Teacher)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">
                        <i class="mdi mdi-close me-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-warning waves-effect waves-light" onclick="confirmReset()">
                        <i class="mdi mdi-refresh me-1"></i>Reset Selected
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Handle "Reset All" checkbox
        document.getElementById('resetAllCheck').addEventListener('change', function() {
            const adminCheck = document.getElementById('resetAdminCheck');
            const teacherCheck = document.getElementById('resetTeacherCheck');
            
            if (this.checked) {
                adminCheck.checked = true;
                teacherCheck.checked = true;
                adminCheck.disabled = true;
                teacherCheck.disabled = true;
            } else {
                adminCheck.disabled = false;
                teacherCheck.disabled = false;
            }
        });
        
        // Confirm and execute reset
        function confirmReset() {
            const adminCheck = document.getElementById('resetAdminCheck').checked;
            const teacherCheck = document.getElementById('resetTeacherCheck').checked;
            
            if (!adminCheck && !teacherCheck) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Ada Pilihan',
                    text: 'Silahkan pilih minimal satu kategori menu untuk di-reset.',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            let message = 'Anda akan me-reset menu: ';
            let parts = [];
            if (adminCheck) parts.push('<strong>Admin Menus</strong>');
            if (teacherCheck) parts.push('<strong>Teacher Menus</strong>');
            message += parts.join(' dan ');
            message += '<br><br>Semua custom name akan dihapus dan kembali ke default name. <strong>Lanjutkan?</strong>';
            
            Swal.fire({
                title: 'Konfirmasi Reset',
                html: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f1b44c',
                cancelButtonColor: '#74788d',
                confirmButtonText: 'Ya, Reset!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeReset(adminCheck, teacherCheck);
                }
            });
        }
        
        // Execute reset based on selection
        function executeReset(resetAdmin, resetTeacher) {
            const adminIds = @json($adminMenuLabels->pluck('id')->toArray());
            const teacherIds = @json($teacherMenuLabels->pluck('id')->toArray());
            
            let idsToReset = [];
            if (resetAdmin) idsToReset = idsToReset.concat(adminIds);
            if (resetTeacher) idsToReset = idsToReset.concat(teacherIds);
            
            // Clear input values for selected IDs (set to empty string, will be converted to null by controller)
            idsToReset.forEach(id => {
                const input = document.querySelector(`input[name="custom_name[${id}]"]`);
                if (input) {
                    input.value = '';
                }
            });
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('resetMenuModal'));
            modal.hide();
            
            // Show loading while submitting
            Swal.fire({
                title: 'Memproses...',
                html: 'Menyimpan perubahan ke database...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Auto-submit form to save changes (empty strings will be converted to null)
            setTimeout(() => {
                document.querySelector('form[action="{{ route('settings.menu-labels.update') }}"]').submit();
            }, 500);
        }
    </script>
@endsection

