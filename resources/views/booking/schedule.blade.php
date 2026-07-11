<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1 style="display: flex; align-items: center; gap: 0.75rem;">
                <span style="background: rgba(6,182,212,0.1); padding: 0.5rem; border-radius: 12px; font-size: 1.5rem;">📅</span> 
                Jadwal Lapangan
            </h1>
            <p>Cek ketersediaan lapangan secara real-time dan pesan slot favorit Anda.</p>
        </div>

        {{-- Filter Section --}}
        <div class="card fade-up fade-up-1" style="margin-bottom: 2rem; padding: 1.5rem; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; background: linear-gradient(135deg, #fff, #f8fafc); border-color: rgba(79,70,229,0.15);">
            <form action="{{ route('booking.schedule') }}" method="GET" style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: flex-end; flex-grow: 1;">
                <div style="flex: 1; min-width: 200px;">
                    <label class="cs-label" style="display: flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> 
                        Pilih Lapangan
                    </label>
                    <select name="field_id" class="cs-select" onchange="this.form.submit()" style="padding: 0.75rem 1rem;">
                        @foreach($fields as $field)
                            <option value="{{ $field->id }}" {{ $selectedFieldId == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center; background: rgba(0,0,0,0.02); padding: 0.5rem; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                    <a href="{{ route('booking.schedule', ['field_id' => $selectedFieldId, 'month' => $prevMonth]) }}" class="btn-outline-sm" style="border: none; background: #fff; padding: 0.5rem 1rem;">&larr;</a>
                    <div style="font-weight: 800; font-size: 1rem; color: #4f46e5; min-width: 140px; text-align: center; text-transform: uppercase; letter-spacing: 1px;">{{ $monthLabel }}</div>
                    <a href="{{ route('booking.schedule', ['field_id' => $selectedFieldId, 'month' => $nextMonth]) }}" class="btn-outline-sm" style="border: none; background: #fff; padding: 0.5rem 1rem;">&rarr;</a>
                </div>
            </form>
        </div>

        {{-- Legend --}}
        <div class="fade-up fade-up-2" style="display: flex; gap: 1.5rem; margin-bottom: 1.25rem; justify-content: flex-end; padding: 0 1rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 16px; height: 16px; background: #dcfce7; border: 2px solid #22c55e; border-radius: 4px; box-shadow: 0 0 10px rgba(34,197,94,0.2);"></div>
                <span style="font-size: 0.8rem; font-weight: 800; color: #166534; text-transform: uppercase; letter-spacing: 1px;">Tersedia</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 16px; height: 16px; background: #fee2e2; border: 2px solid #ef4444; border-radius: 4px;"></div>
                <span style="font-size: 0.8rem; font-weight: 800; color: #991b1b; text-transform: uppercase; letter-spacing: 1px;">Terisi</span>
            </div>
        </div>

        {{-- Schedule Grid --}}
        <div class="card card-lg fade-up fade-up-3" style="padding: 1rem; overflow-x: auto; border: 1px solid rgba(79,70,229,0.1);">
            <table style="width: 100%; border-collapse: separate; border-spacing: 2px;">
                <thead>
                    <tr>
                        <th style="padding: 0.75rem; font-size: 0.75rem; font-weight: 800; color: #4f46e5; text-transform: uppercase; width: 80px; position: sticky; left: 0; background: #fff; z-index: 10; border-bottom: 2px solid rgba(79,70,229,0.1);">Tgl</th>
                        @for($h = 6; $h <= 22; $h++)
                            <th style="padding: 0.75rem 0.25rem; font-size: 0.75rem; font-weight: 800; color: #1e293b; text-align: center; min-width: 55px; border-bottom: 2px solid rgba(0,0,0,0.05);">{{ sprintf('%02d.00', $h) }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($scheduleData as $date => $hours)
                        @php $isPast = \Carbon\Carbon::parse($date)->lt(\Carbon\Carbon::today()); @endphp
                        <tr>
                            <td style="padding: 0.5rem; font-weight: 800; color: {{ $isPast ? '#d4d4d8' : '#18181b' }}; font-size: 0.85rem; position: sticky; left: 0; background: #fff; z-index: 10; border-right: 2px solid rgba(0,0,0,0.03);">
                                {{ \Carbon\Carbon::parse($date)->format('d') }}
                                <span style="font-size: 0.7rem; color: {{ $isPast ? '#e4e4e7' : '#71717a' }}; font-weight: 600; text-transform: uppercase; margin-left: 2px;">{{ \Carbon\Carbon::parse($date)->format('D') }}</span>
                            </td>
                            @foreach($hours as $hour => $isBooked)
                                <td style="padding: 3px;">
                                    @if($isPast)
                                        <div style="height: 32px; background: #f1f5f9; border-radius: 6px;"></div>
                                    @elseif($isBooked)
                                        <div style="height: 32px; background: #fee2e2; border: 1px solid #fca5a5; border-radius: 6px; cursor: not-allowed; display: flex; align-items: center; justify-content: center;">
                                            <svg width="12" height="12" fill="none" stroke="#ef4444" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </div>
                                    @else
                                        <a href="{{ route('booking.index') }}?field_id={{ $selectedFieldId }}&date={{ $date }}&hour={{ $hour }}" style="display: block; height: 32px; background: #dcfce7; border: 1px solid #86efac; border-radius: 6px; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); text-decoration: none;" onmouseover="this.style.background='#bbf7d0'; this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 10px rgba(34,197,94,0.3)'; this.style.borderColor='#4ade80';" onmouseout="this.style.background='#dcfce7'; this.style.transform='scale(1)'; this.style.boxShadow='none'; this.style.borderColor='#86efac';"></a>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fade-up fade-up-4" style="text-align: center; margin-top: 2rem; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(79,70,229,0.1); padding: 0.5rem 1rem; border-radius: 50px;">
                <svg width="16" height="16" fill="none" stroke="#4f46e5" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span style="font-size: 0.8rem; font-weight: 700; color: #4f46e5;">Klik kotak hijau untuk langsung memesan jam tersebut.</span>
            </div>
        </div>
    </div>
</x-app-layout>
