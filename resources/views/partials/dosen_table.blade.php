<div class="table-responsive">
    <table class="table table-borderless table-hover small mb-0">
        <thead>
            <tr class="text-muted small">
                <th>Nama</th>
                <th>NIP</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        @forelse($dosens as $dosen)
            <tr>
                <td>{{ $dosen->nama ?? $dosen->name ?? '—' }}</td>
                <td>{{ $dosen->nip ?? '-' }}</td>
                <td class="text-muted small">{{ $dosen->email ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="2" class="text-muted">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
