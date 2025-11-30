<div class="table-responsive">
    <table class="table table-hover small mb-0">
        <thead>
            <tr class="text-muted small">
                <th>Nama</th>
                <th>NIM</th>
                <th>Stambuk</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
        @forelse($mahasiswas as $m)
            <tr>
                <td>{{ $m->nama ?? $m->name ?? '—' }}</td>
                <td>{{ $m->nim ?? $m->NIM ?? '-' }}</td>
                <td>{{ optional($m->stambuk)->tahun ?? optional($m->stambuk)->kode ?? '-' }}</td>
                <td>{{ optional($m->kelas)->nama_kelas ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
