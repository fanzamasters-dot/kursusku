<div id="course-results">
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Course</th>
                            <th>Status</th>
                            <th class="text-end">Biaya</th>
                            <th class="text-center">Kuota</th>
                            <th>Tanggal Mulai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                                             class="rounded-circle border bg-white"
                                             style="width:40px;height:40px;object-fit:cover">
                                        <div>
                                            <div class="fw-semibold">{{ $course->name }}</div>
                                            <code class="small">{{ $course->code }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badge = ['open' => 'success', 'closed' => 'secondary', 'draft' => 'warning'][$course->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge text-bg-{{ $badge }}">{{ $course->status }}</span>
                                </td>
                                <td class="text-end">Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $course->quota }}</td>
                                <td>{{ $course->start_date->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('courses.show', $course) }}"
                                           class="btn btn-sm btn-outline-secondary">Detail</a>
                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="btn btn-sm btn-outline-success">Edit</a>

                                        @if (auth()->user()->isAdmin())
                                            <form method="POST"
                                                  action="{{ route('courses.destroy', $course) }}"
                                                  onsubmit="return confirm('Hapus course ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada course yang sesuai pencarian/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">
            @if ($courses->total() > 0)
                Menampilkan {{ $courses->firstItem() }}-{{ $courses->lastItem() }}
                dari {{ $courses->total() }} course
            @else
                0 course
            @endif
        </small>
        {{ $courses->links() }}
    </div>
</div>
