<div class="table-responsive">
    <table class="table table-borderless table-hover small mb-0">
        <thead>
            <tr class="text-muted small">
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
        @forelse($mataKuliah as $mk)
            <tr>
                <td>{{ $mk->kode_mk ?? $mk->kode ?? '-' }}</td>
                <td>{{ $mk->nama_mk ?? $mk->nama ?? $mk->name ?? '-' }}</td>
                <td>{{ $mk->sks ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-muted">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
