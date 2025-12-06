<ul class="metismenu list-unstyled" id="side-menu">
    @canany(['read-dashboard'])
        <li class="menu-title" data-key="t-menu">Home</li>
    @endcanany
    @can('read-dashboard')
        <li>
            @role('Guru')
                @if (session()->get('course'))
                    <a href="{{ route('classroom.home', ['course' => hashId(getClassroomInfo()->id)]) }}" data-toggle="ajax">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">{{ getMenuLabel('home-classroom') }}</span>
                    </a>
                @else
                    <a href="{{ route('teachers.dashboard') }}" data-toggle="ajax">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">{{ getMenuLabel('dashboard') }}</span>
                    </a>
                @endif
            @endrole
            @role('Siswa')
                <a href="{{ route('students.dashboard') }}" data-toggle="ajax">
                    <i data-feather="home"></i>
                    <span data-key="t-dashboard">{{ getMenuLabel('dashboard') }}</span>
                </a>
            @endrole
            @unlessrole('Siswa|Guru')
                <a href="{{ route('admin.dashboard') }}" data-toggle="ajax">
                    <i data-feather="home"></i>
                    <span data-key="t-dashboard">{{ getMenuLabel('dashboard') }}</span>
                </a>
            @endunlessrole
        </li>
    @endcan

    @can('read-student-ebooks')
        @role('Siswa')
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="tablet"></i>
                    <span data-key="t-student-ebook">{{ getMenuLabel('e-book') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    <li>
                        <a href="{{ route('student.ebook.catalog') }}" data-toggle="ajax">
                            Katalog E-Book
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.ebook.my-access') }}" data-toggle="ajax">
                            Akses Saya
                        </a>
                    </li>
                </ul>
            </li>
        @endrole
    @endcan

    <li class="menu-title" data-key="t-application">Application</li>
    @unlessrole('Guru|Siswa')
        @canany(['create-majors', 'read-class-groups', 'read-teacher'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="grid"></i>
                    <span data-key="t-master-data">{{ getMenuLabel('master-data') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('create-position')
                        <li><a href="{{ route('position') }}" data-toggle="ajax">{{ getMenuLabel('data-jabatan') }}</a></li>
                    @endcan
                    @can('create-majors')
                        <li><a href="{{ route('majors') }}" data-toggle="ajax">{{ getMenuLabel('data-jurusan') }}</a></li>
                    @endcan
                    @can('read-class-groups')
                        <li><a href="{{ route('class-groups') }}" data-toggle="ajax">{{ getMenuLabel('data-kelas') }}</a></li>
                    @endcan
                    @can('read-teacher')
                        <li><a href="{{ route('teacher') }}" data-toggle="ajax">{{ getMenuLabel('data-guru') }}</a></li>
                    @endcan
                    @can('read-teacher')
                        <li><a href="{{ route('student') }}" data-toggle="ajax">{{ getMenuLabel('data-siswa') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany(['read-subjects', 'read-study-years'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="bookmark"></i>
                    <span data-key="t-lessons">{{ getMenuLabel('pelajaran') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-subjects')
                        <li><a href="{{ route('subjects') }}" data-toggle="ajax">{{ getMenuLabel('mata-pelajaran') }}</a></li>
                    @endcan
                    @can('read-study-years')
                        <li><a href="{{ route('study-years') }}" data-toggle="ajax">{{ getMenuLabel('tahun-ajaran') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @can('read-shift')
            <li>
                <a href="{{ route('shift') }}" data-toggle="ajax">
                    <i data-feather="clock"></i>
                    <span data-key="t-shift">{{ getMenuLabel('shift') }}</span>
                </a>
            </li>
        @endcan
        @can('read-student-classes')
            <li>
                <a href="{{ route('student-classes') }}" data-toggle="ajax">
                    <i data-feather="server"></i>
                    <span data-key="t-class">{{ getMenuLabel('kelas-siswa') }}</span>
                </a>
            </li>
        @endcan
        @can('read-course')
            <li>
                <a href="{{ route('course') }}" data-toggle="ajax">
                    <i data-feather="book-open"></i>
                    <span data-key="t-course">{{ getMenuLabel('course') }}</span>
                </a>
            </li>
        @endcan
        @canany(['read-library-dashboard', 'read-book-categories', 'read-books', 'read-book-loans'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="book"></i>
                    <span data-key="t-library">{{ getMenuLabel('e-library') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-library-dashboard')
                        <li><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('library-dashboard') }}</a></li>
                    @endcan
                    @can('read-book-categories')
                        <li><a href="{{ route('book-categories.index') }}" data-toggle="ajax">{{ getMenuLabel('kategori-buku') }}</a></li>
                    @endcan
                    @can('read-books')
                        <li><a href="{{ route('books.index') }}" data-toggle="ajax">{{ getMenuLabel('buku') }}</a></li>
                    @endcan
                    @can('read-book-loans')
                        <li><a href="{{ route('book-loans.index') }}" data-toggle="ajax">{{ getMenuLabel('peminjaman-buku') }}</a></li>
                    @endcan
                    @can('read-library-settings')
                        <li><a href="{{ route('library.settings') }}" data-toggle="ajax">{{ getMenuLabel('pengaturan-library') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany(['read-ebook-dashboard', 'read-ebook-categories', 'read-ebooks', 'manage-ebook-access'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="tablet"></i>
                    <span data-key="t-ebook">{{ getMenuLabel('e-book') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-ebook-dashboard')
                        <li><a href="{{ route('ebook.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('ebook-dashboard') }}</a></li>
                    @endcan
                    @can('read-ebook-categories')
                        <li><a href="{{ route('ebook-categories.index') }}" data-toggle="ajax">{{ getMenuLabel('kategori-ebook') }}</a></li>
                    @endcan
                    @can('read-ebooks')
                        <li><a href="{{ route('ebooks.index') }}" data-toggle="ajax">{{ getMenuLabel('ebook') }}</a></li>
                    @endcan
                    @can('manage-ebook-access')
                        <li><a href="{{ route('ebook.access') }}" data-toggle="ajax">{{ getMenuLabel('manajemen-akses-ebook') }}</a></li>
                    @endcan
                    @can('read-ebook-settings')
                        <li><a href="{{ route('ebook.settings') }}" data-toggle="ajax">{{ getMenuLabel('pengaturan-ebook') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany(['read-school-present', 'read-admin-class-attendance'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="user-check"></i>
                    <span data-key="t-attendance">{{ getMenuLabel('presensi-siswa') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-admin-class-attendance')
                        <li><a href="{{ route('admin.class-attendance') }}" data-toggle="ajax">{{ getMenuLabel('presensi-kelas-ajar') }}</a></li>
                    @endcan
                    @can('read-school-present')
                        <li><a href="{{ route('school-presents') }}" data-toggle="ajax">{{ getMenuLabel('presensi-sekolah') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany(['read-semester-assessment'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="award"></i>
                    <span data-key="t-student-scores">{{ getMenuLabel('nilai-siswa') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-semester-assessment')
                        <li><a href="{{ route('semester-assessment') }}" data-toggle="ajax">{{ getMenuLabel('nilai-semester') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @can('read-announcements')
            <li>
                <a href="{{ route('announcements') }}" data-toggle="ajax">
                    <i data-feather="volume-2"></i>
                    <span data-key="t-announcement">{{ getMenuLabel('pengumuman') }}</span>
                </a>
            </li>
        @endcan
        @can('read-wa-gateway')
            <li>
                <a href="{{ route('wa-gateway') }}" data-toggle="ajax">
                    <i data-feather="message-circle"></i>
                    <span data-key="t-announcement">{{ getMenuLabel('wa-gateway') }}</span>
                </a>
            </li>
        @endcan
        @canany(['read-users', 'read-roles'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="user"></i>
                    <span data-key="t-management-users">{{ getMenuLabel('management-users') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-users')
                        <li><a href="{{ route('users') }}" data-toggle="ajax">{{ getMenuLabel('users') }}</a></li>
                    @endcan
                    @can('read-roles')
                        <li><a href="{{ route('roles') }}" data-toggle="ajax">{{ getMenuLabel('roles') }}</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany(['read-settings', 'read-holiday-settings'])
            <li>
                <a href="javascript: void(0)" class="has-arrow">
                    <i data-feather="settings"></i>
                    <span data-key="t-settings">{{ getMenuLabel('settings') }}</span>
                </a>
                <ul class="submenu" aria-expanded="false">
                    @can('read-settings')
                        <li><a href="{{ route('settings') }}" data-toggle="ajax">{{ getMenuLabel('setup-aplikasi') }}</a></li>
                    @endcan
                    @can('read-holiday-settings')
                        <li><a href="{{ route('settings.holiday.index') }}" data-toggle="ajax">{{ getMenuLabel('setup-hari-libur') }}</a></li>
                    @endcan
                    @can('read-settings')
                        <li><a href="{{ route('settings.error-logs') }}" data-toggle="ajax"><i class="text-danger">●</i> Error Logs</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany
    @endunlessrole

    @role('Guru')
        @if (session()->get('course'))
            @can('read-video-conference')
                <li>
                    <a href="{{ route('classroom.video-conference.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="video"></i>
                        <span data-key="t-teacher-video-conference">{{ getMenuLabel('video-conference') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-video-conference')
                <li>
                    <a href="{{ route('classroom.broadcast_wa.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="message-circle"></i>
                        <span data-key="t-teacher-video-conference">{{ getMenuLabel('broadcast-wa') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-class-attendance')
                <li>
                    <a href="{{ route('classroom.class-attendance.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="calendar"></i>
                        <span data-key="t-teacher-attendance">{{ getMenuLabel('absensi-kelas') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-basic-competence')
                <li>
                    <a href="{{ route('classroom.basic-competences.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="briefcase"></i>
                        <span data-key="t-teacher-basic-comptence">{{ getMenuLabel('kompetensi-dasar') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-lesson-plan')
                <li>
                    <a href="{{ route('classroom.lesson-plan.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="file-text"></i>
                        <span data-key="t-teacher-lesson-plan">{{ getMenuLabel('rpp') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-student-incident')
                <li>
                    <a href="{{ route('classroom.student-incidents', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="alert-triangle"></i>
                        <span data-key="t-teacher-student-incident">{{ getMenuLabel('kejadian-siswa') }}</span>
                    </a>
                </li>
            @endcan
            @can('create-teaching-materials')
                <li>
                    <a href="{{ route('classroom.teaching-materials', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="book-open"></i>
                        <span data-key="t-teacher-materials">{{ getMenuLabel('materi-bahan-ajar') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-student-class-list')
                <li>
                    <a href="{{ route('classroom.students', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="users"></i>
                        <span data-key="t-teacher-student-lists">{{ getMenuLabel('daftar-siswa-kelas') }}</span>
                    </a>
                </li>
            @endcan
            @canany(['read-teacher-skill-assessment', 'read-teacher-semester-assessment',
                'read-teacher-knowledge-assessment'])
                <li>
                    <a href="javascript: void(0)" class="has-arrow">
                        <i data-feather="clipboard"></i>
                        <span data-key="t-teacher-score">{{ getMenuLabel('ujian-tugas') }}</span>
                    </a>
                    <ul class="submenu" aria-expanded="false">
                        @can('read-teacher-knowledge-assessment')
                            <li><a href="{{ route('classroom.knowledge-assessments', ['course' => hashId(getClassroomInfo()->id)]) }}"
                                    data-toggle="ajax"> {{ getMenuLabel('penilaian-pengetahuan') }}</a></li>
                        @endcan
                        @can('read-teacher-skill-assessment')
                            <li><a href="{{ route('classroom.skill-assessments', ['course' => hashId(getClassroomInfo()->id)]) }}"
                                    data-toggle="ajax"> {{ getMenuLabel('penilaian-keterampilan') }}</a></li>
                        @endcan
                        @can('read-teacher-semester-assessment')
                            <li><a href="{{ route('classroom.semester-assessments', ['course' => hashId(getClassroomInfo()->id)]) }}"
                                    data-toggle="ajax"> {{ getMenuLabel('penilaian-semester') }}</a></li>
                        @endcan
                        @can('read-teacher-semester-assessment')
                            <li><a href="{{ route('classroom.quiz-assessments', ['course' => hashId(getClassroomInfo()->id)]) }}"
                                    data-toggle="ajax"> {{ getMenuLabel('penilaian-quiz') }}</a></li>
                        @endcan
                    </ul>
                </li>
            @endcanany
            @can('read-quiz')
                <li>
                    <a href="{{ route('classroom.quiz.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="help-circle"></i>
                        <span data-key="t-teacher-quiz">{{ getMenuLabel('quiz') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-library-dashboard')
                <li>
                    <a href=""
                        data-toggle="ajax">
                        <i data-feather="help-circle"></i>
                        <span data-key="t-teacher-quiz">{{ getMenuLabel('e-library') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-monitoring-activity')
                <li>
                    <a href="{{ route('classroom.activity-monitoring', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="monitor"></i>
                        <span data-key="t-teacher-activity">{{ getMenuLabel('monitor-aktifitas') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-course-setting')
                <li>
                    <a href="{{ route('classroom.settings', ['course' => hashId(getClassroomInfo()->id)]) }}"
                        data-toggle="ajax">
                        <i data-feather="settings"></i>
                        <span data-key="t-teacher-settings">{{ getMenuLabel('pengaturan-kelas') }}</span>
                    </a>
                </li>
            @endcan
            <li>
                <a href="{{ route('classroom.signout') }}">
                    <i data-feather="log-out"></i>
                    <span data-key="t-teacher-settings">{{ getMenuLabel('keluar-kelas') }}</span>
                </a>
            </li>
        @else
            @can('read-teacher-library')
                <li>
                    <a href="{{ route('teacher.library.index') }}" data-toggle="ajax">
                        <i data-feather="book"></i>
                        <span data-key="t-teacher-library">{{ getMenuLabel('e-library') }}</span>
                    </a>
                </li>
            @endcan
            @can('read-teacher-ebooks')
                <li>
                    <a href="javascript: void(0)" class="has-arrow">
                        <i data-feather="tablet"></i>
                        <span data-key="t-teacher-ebook">{{ getMenuLabel('e-book') }}</span>
                    </a>
                    <ul class="submenu" aria-expanded="false">
                        <li>
                            <a href="{{ route('teacher.ebook.catalog') }}" data-toggle="ajax">
                                Katalog E-Book
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('teacher.ebook.my-access') }}" data-toggle="ajax">
                                Akses Saya
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan
            {{-- <li>
                <a href="#" data-toggle="ajax">
                    <i data-feather="bookmark"></i>
                    <span data-key="t-teacher-lessons">Mata Pelajaran</span>
                </a>
            </li>
            <li>
                <a href="#" data-toggle="ajax">
                    <i data-feather="book-open"></i>
                    <span data-key="t-teacher-work-book">Buku Kerja</span>
                </a>
            </li>
            <li>
                <a href="#" data-toggle="ajax">
                    <i data-feather="user-check"></i>
                    <span data-key="t-teacher-attendance">Absensi</span>
                </a>
            </li>
            <li>
                <a href="#" data-toggle="ajax">
                    <i data-feather="bar-chart-2"></i>
                    <span data-key="t-teacher-progress">Progress Anda</span>
                </a>
            </li> --}}
        @endif
    @endrole
</ul>
