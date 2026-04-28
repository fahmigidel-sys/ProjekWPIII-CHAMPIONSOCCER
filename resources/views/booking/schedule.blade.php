<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Cek Jadwal Lapangan</h1>
            <p>Lihat ketersediaan jam lapangan selama satu bulan penuh.</p>
        </div>

        {{-- Filter --}}
        <div class="card card-lg fade-up fade-up-1" style="margin-bottom: 1.5rem;">
            <form action="{{ route('booking.schedule') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 180px;">
                    <label class="cs-label">Pilih Lapangan</label>
                    <select name="field_id" class="cs-select" onchange="this.form.submit()">
                        @foreach($fields as $field)
                            <option value="{{ $field->id }}" {{ $selectedFieldId == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: center; min-width: 220px; justify-content: center;">
                    <a href="{{ route('booking.schedule', ['field_id' => $selectedFieldId, 'month' => $prevMonth]) }}" class="btn-outline-sm">←</a>
                    <div style="font-weight: 700; font-size: 1rem; color: #0f172a; min-width: 130px; text-align: center;">{{ $monthLabel }}</div>
                    <a href="{{ route('booking.schedule', ['field_id' => $selectedFieldId, 'month' => $nextMonth]) }}" class="btn-outline-sm">→</a>
                </div>
            </form>
        </div>

        {{-- Legend --}}
        <div class="fade-up fade-up-2" style="display: flex; gap: 1.25rem; margin-bottom: 1rem; justify-content: center;">
            <div style="display: flex; align-items: center; gap: 0.4rem;">
                <div style="width: 14px; height: 14px; background: rgba(5,150,105,0.12); border: 1px solid rgba(5,150,105,0.4); border-radius: 3px;"></div>
                <span style="font-size: 0.72rem; color: #64748b;">Tersedia</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.4rem;">
                <div style="width: 14px; height: 14px; background: rgba(248,113,113,0.12); border: 1px solid rgba(248,113,113,0.4); border-radius: 3px;"></div>
                <span style="font-size: 0.72rem; color: #64748b;">Terisi</span>
            </div>
        </div>

        {{-- Schedule Grid --}}
        <div class="card card-lg fade-up fade-up-3" style="padding: 0.75rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 1px;">
                <thead>
                    <tr>
                        <th style="padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase; width: 70px; position: sticky; left: 0; background: #ffffff; z-index: 10;">Tgl</th>
                        @for($h = 6; $h <= 22; $h++)
                            <th style="padding: 0.5rem 0.15rem; font-size: 0.6rem; font-weight: 500; color: #94a3b8; text-align: center; min-width: 40px;">{{ sprintf('%02d', $h) }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($scheduleData as $date => $hours)
                        @php $isPast = \Carbon\Carbon::parse($date)->lt(\Carbon\Carbon::today()); @endphp
                        <tr>
                            <td style="padding: 0.35rem 0.5rem; font-weight: 600; color: {{ $isPast ? '#cbd5e1' : '#0f172a' }}; font-size: 0.75rem; position: sticky; left: 0; background: #ffffff; z-index: 10; border-right: 1px solid rgba(16,185,129,0.03);">
                                {{ \Carbon\Carbon::parse($date)->format('d') }}
                                <span style="font-size: 0.6rem; color: {{ $isPast ? '#e2e8f0' : '#64748b' }}; font-weight: 400;">{{ \Carbon\Carbon::parse($date)->format('D') }}</span>
                            </td>
                            @foreach($hours as $hour => $isBooked)
                                <td style="padding: 2px;">
                                    @if($isPast)
                                        <div style="height: 26px; background: rgba(16,185,129,0.03); border-radius: 4px;"></div>
                                    @elseif($isBooked)
                                        <div style="height: 26px; background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); border-radius: 4px; cursor: not-allowed;"></div>
                                    @else
                                        <a href="{{ route('booking.index') }}?field_id={{ $selectedFieldId }}&date={{ $date }}&hour={{ $hour }}" style="display: block; height: 26px; background: rgba(5,150,105,0.06); border: 1px solid rgba(5,150,105,0.2); border-radius: 4px; transition: all 0.15s;" onmouseover="this.style.background='rgba(5,150,105,0.15)'" onmouseout="this.style.background='rgba(5,150,105,0.06)'"></a>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fade-up fade-up-4" style="text-align: center; margin-top: 1.25rem;">
            <p style="font-size: 0.75rem; color: #94a3b8;">Klik kotak hijau untuk langsung memesan jam tersebut.</p>
        </div>
    </div>
</x-app-layout>
