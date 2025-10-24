@extends('layout.admin')

@section('content')
@php
use App\Models\Request as RequestModel;
use App\Models\RequestLog;
use App\Models\Notification;

$requests = RequestModel::with('user')->latest()->get();
$logs = RequestLog::with('request.user','user')->latest()->get();
$unreadCount = Notification::where('is_read', false)->count();
$latestNotifications = Notification::latest()->take(5)->get();

// Tooltip teks
$statusTooltips = [
    'Pending' => 'Menunggu diproses',
    'In Progress' => 'Sedang dikerjakan',
    'Completed' => 'Telah selesai',
    'Rejected' => 'Ditolak / tidak disetujui'
];
@endphp

<!-- Filter + Export PDF -->
<div class="flex flex-wrap gap-4 mb-6 items-end">
    <form id="exportPdfForm" method="GET" action="{{ route('reports.monthly.download') }}" class="mb-0">
        <input type="hidden" name="month" id="pdfMonth">
        <input type="hidden" name="year" id="pdfYear">
        <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 transition duration-300">
            Export PDF
        </button>
    </form>

    <!-- Filter Status -->
    <div>
        <label class="block text-gray-700 text-sm font-bold mb-1">Filter Status:</label>
        <select id="filterStatus" class="p-2 border rounded">
            <option value="">Semua</option>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
            <option value="Rejected">Rejected</option>
        </select>
    </div>

    <!-- Filter Priority -->
    <div>
        <label class="block text-gray-700 text-sm font-bold mb-1">Filter Priority:</label>
        <select id="filterPriority" class="p-2 border rounded">
            <option value="">Semua</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select>
    </div>

    <!-- Filter Bulan -->
    <div>
        <label class="block text-gray-700 text-sm font-bold mb-1">Filter Bulan:</label>
        <select id="filterMonth" class="p-2 border rounded">
            <option value="">Semua</option>
            @for($m=1; $m<=12; $m++)
                <option value="{{ str_pad($m,2,'0',STR_PAD_LEFT) }}">{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
            @endfor
        </select>
    </div>

    <!-- Filter Tahun -->
    <div>
        <label class="block text-gray-700 text-sm font-bold mb-1">Filter Tahun:</label>
        <select id="filterYear" class="p-2 border rounded">
            <option value="">Semua</option>
            @php $currentYear = date('Y'); @endphp
            @for($y=$currentYear; $y>=($currentYear-5); $y--)
                <option value="{{ $y }}">{{ $y }}</option>
            @endfor
        </select>
    </div>
</div>

<!-- Grid Request Card -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="adminDashboard">
    @foreach($requests as $req)
    <div class="request-card bg-white/20 rounded-xl shadow-lg neon-hover transition duration-500 flex flex-col"
         data-status="{{ $req->status }}"
         data-priority="{{ $req->priority }}"
         data-month="{{ $req->created_at->format('m') }}"
         data-year="{{ $req->created_at->format('Y') }}"
         data-request-id="{{ $req->id }}">

        <!-- Header Card -->
        <div class="flex justify-between items-center p-4 cursor-pointer toggle-card">
            <h3 class="text-lg font-bold text-gray-800">{{ $req->title }}</h3>
            <button class="minimize-card px-2 py-1 bg-gray-200 rounded hover:bg-gray-300 transition duration-300">-</button>
        </div>

        <!-- Body Card -->
        <div class="card-body p-4 flex flex-col gap-2">
            <p><strong>User:</strong> {{ $req->user->name }}</p>
            <p><strong>Kategori:</strong> {{ $req->category }}</p>
            <p><strong>Deskripsi:</strong> {{ $req->description }}</p>
            <p>
                <strong>Status:</strong>
                <span class="status-text font-semibold px-2 py-1 rounded cursor-help transition-all duration-300
                    {{ $req->status=='Pending'?'bg-yellow-100 text-yellow-700 hover:bg-yellow-200':($req->status=='In Progress'?'bg-blue-100 text-blue-700 hover:bg-blue-200':($req->status=='Completed'?'bg-green-100 text-green-700 hover:bg-green-200':'bg-gray-100 text-gray-700 hover:bg-gray-200')) }}"
                    title="{{ $statusTooltips[$req->status] ?? '' }}">
                    {{ $req->status }}
                </span>

                <select class="status-select hidden p-1 rounded border border-gray-300 ml-2">
                    <option value="Pending" {{ $req->status=='Pending'?'selected':'' }}>Pending</option>
                    <option value="In Progress" {{ $req->status=='In Progress'?'selected':'' }}>In Progress</option>
                    <option value="Completed" {{ $req->status=='Completed'?'selected':'' }}>Completed</option>
                    <option value="Rejected" {{ $req->status=='Rejected'?'selected':'' }}>Rejected</option>
                </select>

                <button type="button" class="edit-status-btn px-2 py-1 text-sm bg-gray-200 rounded ml-2 hover:bg-gray-300 transition duration-300">Edit</button>
            </p>
            <p><strong>Priority:</strong> {{ $req->priority }}</p>
            <p><strong>Tanggal:</strong> {{ $req->created_at->format('d-m-Y') }}</p>

            <!-- Case Close -->
            <div class="mt-2 border-t pt-2 case-close">
                <h4 class="font-semibold text-gray-700">Case Close</h4>
                @php
                    $caseLogs = $logs
                        ->where('request_id', $req->id)
                        ->filter(function($log){
                            return in_array(strtolower($log->status), ['case_closed','completed']);
                        });
                @endphp
                <ul class="list-disc list-inside transition-all duration-300">
                    @forelse($caseLogs as $log)
                        <li>{{ $log->user->name ?? '-' }} ({{ \Carbon\Carbon::parse($log->changed_at)->format('d-m-Y H:i:s') }}) @if(strtolower($log->status) === 'case_closed') <span class="text-xs text-gray-500 italic">— auto</span> @endif</li>
                    @empty
                        <p class="text-gray-500">Belum ada case close</p>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const cards = document.querySelectorAll('.request-card');
    const filterStatus = document.getElementById('filterStatus');
    const filterPriority = document.getElementById('filterPriority');
    const filterMonth = document.getElementById('filterMonth');
    const filterYear = document.getElementById('filterYear');
    const pdfMonth = document.getElementById('pdfMonth');
    const pdfYear = document.getElementById('pdfYear');

    const serverTimeNow = "{{ now()->format('d-m-Y H:i:s') }}";

    function setStatusColor(spanEl, status) {
        spanEl.classList.remove('bg-yellow-100','bg-blue-100','bg-green-100','bg-gray-100','text-yellow-700','text-blue-700','text-green-700','text-gray-700');
        if(status === 'Pending') spanEl.classList.add('bg-yellow-100','text-yellow-700');
        else if(status === 'In Progress') spanEl.classList.add('bg-blue-100','text-blue-700');
        else if(status === 'Completed') spanEl.classList.add('bg-green-100','text-green-700');
        else spanEl.classList.add('bg-gray-100','text-gray-700');
    }

    function applyFilters(){
        const status = filterStatus.value;
        const priority = filterPriority.value;
        const month = filterMonth.value;
        const year = filterYear.value;

        cards.forEach(card=>{
            let show = true;
            if(status && card.dataset.status !== status) show = false;
            if(priority && card.dataset.priority !== priority) show = false;
            if(month && card.dataset.month !== month) show = false;
            if(year && card.dataset.year !== year) show = false;
            card.style.display = show ? 'flex' : 'none';
        });

        pdfMonth.value = month;
        pdfYear.value = year;
    }

    [filterStatus, filterPriority, filterMonth, filterYear].forEach(el=>{
        if(el) el.addEventListener('change', applyFilters);
    });
    applyFilters();

    document.querySelectorAll('.edit-status-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            const select = this.closest('.request-card').querySelector('.status-select');
            select.classList.toggle('hidden');
            if(!select.classList.contains('hidden')) select.focus();
        });
    });

    document.querySelectorAll('.status-select').forEach(select=>{
        select.addEventListener('change', function(){
            const card = this.closest('.request-card');
            const requestId = card.dataset.requestId;
            const newStatus = this.value;
            const statusSpan = card.querySelector('.status-text');
            const caseCloseList = card.querySelector('.case-close ul');
            const updateUrl = `{{ url('/admin/request') }}/${requestId}/status`;

            fetch(updateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    statusSpan.textContent = data.status;
                    setStatusColor(statusSpan, data.status);
                    statusSpan.title = data.status_tooltip || '';
                    card.dataset.status = data.status;
                    this.classList.add('hidden');

                    if(data.case_closed){
                        const emptyP = caseCloseList.querySelector('p');
                        if(emptyP) emptyP.remove();
                        const li = document.createElement('li');
                        li.textContent = `${data.case_closed.user} (${data.case_closed.changed_at})`;
                        li.classList.add('opacity-0', 'transition-opacity', 'duration-500');
                        caseCloseList.appendChild(li);
                        setTimeout(()=>{ li.classList.remove('opacity-0'); }, 10);
                    } else if(data.status === 'Completed'){
                        const emptyP = caseCloseList.querySelector('p');
                        if(emptyP) emptyP.remove();
                        const li = document.createElement('li');
                        li.textContent = `{{ auth()->user()->name }} (${serverTimeNow})`;
                        li.classList.add('opacity-0', 'transition-opacity', 'duration-500');
                        caseCloseList.appendChild(li);
                        setTimeout(()=>{ li.classList.remove('opacity-0'); }, 10);
                    }
                } else {
                    alert('Gagal mengubah status: ' + (data.message || 'Server error'));
                }
            })
            .catch(err=>{
                console.error(err);
                alert('Terjadi kesalahan saat update status.');
            });
        });
    });

    // Toggle / minimize card with smooth animation
    function slideToggle(el){
        if(window.getComputedStyle(el).display === 'none'){
            el.style.removeProperty('display');
            let height = el.scrollHeight;
            el.style.height = '0px';
            el.offsetHeight;
            el.style.transition = 'height 0.3s ease';
            el.style.height = height + 'px';
            setTimeout(()=>{ el.style.removeProperty('height'); el.style.removeProperty('transition'); }, 310);
        } else {
            let height = el.scrollHeight;
            el.style.height = height + 'px';
            el.offsetHeight;
            el.style.transition = 'height 0.3s ease';
            el.style.height = '0px';
            setTimeout(()=>{ el.style.display='none'; el.style.removeProperty('height'); el.style.removeProperty('transition'); }, 310);
        }
    }

    document.querySelectorAll('.toggle-card .minimize-card').forEach(btn => {
        btn.addEventListener('click', function(e){
            e.stopPropagation();
            const cardBody = this.closest('.request-card').querySelector('.card-body');
            if(cardBody){
                slideToggle(cardBody);
                this.textContent = cardBody.style.display === 'none' ? '+' : '-';
            }
        });
    });

    document.querySelectorAll('.toggle-card').forEach(header=>{
        header.addEventListener('click', function(e){
            if(e.target.classList.contains('minimize-card')) return;
            const cardBody = this.closest('.request-card').querySelector('.card-body');
            const btn = this.querySelector('.minimize-card');
            if(cardBody && btn){
                slideToggle(cardBody);
                btn.textContent = cardBody.style.display === 'none' ? '+' : '-';
            }
        });
    });

});
</script>
@endsection
