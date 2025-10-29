<div class="row">
    <div class="col-xl-9 col-lg-12">
        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1 overflow-hidden">
                                <p class="text-truncate font-size-14 mb-2">Total Buku</p>
                                <h4 class="mb-0">{{ $totalBooks }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1 overflow-hidden">
                                <p class="text-truncate font-size-14 mb-2">Dipinjam</p>
                                <h4 class="mb-0">{{ $totalLoans }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1 overflow-hidden">
                                <p class="text-truncate font-size-14 mb-2">Terlambat</p>
                                <h4 class="mb-0">{{ $overdueLoans }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1 overflow-hidden">
                                <p class="text-truncate font-size-14 mb-2">Tersedia</p>
                                <h4 class="mb-0">{{ $availableBooks }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">Peminjaman Terbaru</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($recentLoans->count() > 0)
                    <div class="list-group">
                        @foreach($recentLoans as $loan)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <strong class="mb-2">{{ $loan->book->title }}</strong>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-user'></i>
                                            @if($loan->student)
                                                {{ $loan->student->user->name }} (Siswa)
                                            @elseif($loan->teacher)
                                                {{ $loan->teacher->user->name }} (Guru)
                                            @else
                                                -
                                            @endif
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-calendar'></i> {{ $loan->loan_date->format('d M Y') }}
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-primary">{{ $loan->status }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class='bx bx-book text-muted' style="font-size: 48px;"></i>
                        <h6 class="text-muted mt-2">Tidak Ada Peminjaman</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-12">
        <!-- Overdue Books -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2">
                    <h5 class="card-title">
                        Buku Terlambat <span class="badge bg-danger ms-1">{{ $overdueLoans }}</span>
                    </h5>
                </div>
            </div>
            <div class="card-body">
                @if($overdueBooks->count() > 0)
                    <div class="list-group">
                        @foreach($overdueBooks as $loan)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <strong class="mb-2">{{ $loan->book->title }}</strong>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-user'></i>
                                            @if($loan->student)
                                                {{ $loan->student->user->name }} (Siswa)
                                            @elseif($loan->teacher)
                                                {{ $loan->teacher->user->name }} (Guru)
                                            @else
                                                -
                                            @endif
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-time'></i> Jatuh tempo: {{ $loan->due_date->format('d M Y') }}
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-danger">Terlambat</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class='bx bx-check-circle text-success' style="font-size: 48px;"></i>
                        <h6 class="text-success mt-2">Tidak Ada Buku Terlambat</h6>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <div class="flex-grow-1">
                        <h5 class="font-size-16 mb-1">Statistik Hari Ini</h5>
                        <p class="text-muted font-size-13">
                            Peminjaman: {{ $todayLoans }} buku
                        </p>
                        <div class="d-flex flex-wrap align-items-start gap-2 gap-lg-3 text-muted font-size-13">
                            <div><i class="mdi mdi-book-education me-1 align-middle"></i>{{ $totalCategories }} Kategori</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
