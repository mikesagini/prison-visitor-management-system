<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dayjs/dayjs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dayjs/plugin/relativeTime.js"></script>

<style>
body { font-family: ui-sans-serif, system-ui; }
.stat-number { font-size: 1.9rem; font-weight: bold; }
.stat-label { font-size: 0.9rem; opacity: 0.9; }

.pulse-update { animation: pulseFade 0.5s ease; }
@keyframes pulseFade {
0% { transform: scale(1); }
50% { transform: scale(1.08); }
100% { transform: scale(1); }
}

.increase { background-color: rgba(34,197,94,0.2); }
.decrease { background-color: rgba(239,68,68,0.2); }

.activity-log div:nth-child(odd){background:#f9fafb;}
.activity-log div:nth-child(even){background:#fff;}
.activity-log div:hover{background:#e0f2fe;}
.activity-timestamp{background:#f3f4f6;padding:.2rem .4rem;border-radius:.25rem;}
.fade-in{animation:fadeIn .6s ease-out;}
@keyframes fadeIn{0%{opacity:0;transform:translateY(-10px);}100%{opacity:1;transform:translateY(0);}}

.flash-new{position:relative;background:#fef3c7;animation:flashFade 4s forwards;}
@keyframes flashFade{0%{background:#fef3c7;}100%{background:inherit;}}
.flash-progress{position:absolute;bottom:0;left:0;height:3px;background:#f59e0b;width:100%;animation:progressBar 4s linear forwards;}
@keyframes progressBar{0%{width:100%;}100%{width:0%;}}

.activity-slide-down{animation:activitySlideDown .5s ease-out forwards;}
@keyframes activitySlideDown{0%{transform:translateY(-20px);opacity:0;}100%{transform:translateY(0);opacity:1;}}

@media (max-width: 1024px) {
.flex { flex-direction: column; }
aside { width: 100% !important; }
}
@media (max-width: 768px) {
.grid-cols-4 { grid-template-columns: repeat(2, 1fr) !important; }
.grid-cols-3 { grid-template-columns: 1fr !important; }
.grid-cols-2 { grid-template-columns: 1fr !important; }
}
@media (max-width: 480px) {
.stat-number { font-size: 1.4rem; }
}
</style>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

<aside class="w-64 bg-white shadow-lg flex flex-col justify-between">
<div>
<div class="p-6 text-blue-600 font-bold text-lg">Prison Admin</div>

<nav class="mt-4 space-y-2 px-4">
<a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-blue-50">Dashboard</a>
<a href="{{ route('admin.visitors.index') }}" class="block px-4 py-2 hover:bg-blue-50">Visitors</a>
<a href="{{ route('admin.prisoners.index') }}" class="block px-4 py-2 hover:bg-blue-50">Prisoners</a>
<a href="{{ route('admin.visits.index') }}" class="block px-4 py-2 hover:bg-blue-50">Visit Requests</a>
</nav>
</div>

<div class="p-4">
<form method="POST" action="{{ route('admin.logout') }}">
@csrf
<button class="w-full bg-red-500 text-white py-2 rounded">Logout</button>
</form>
</div>
</aside>

<main class="flex-1 p-6">

<div class="flex justify-between items-center mb-6">
<h1 class="text-xl font-semibold">Admin Dashboard</h1>

<div class="flex items-center gap-4">
<div class="text-right hidden sm:block">
<p class="text-sm text-gray-500">Welcome</p>
<p class="font-semibold text-blue-600">Super Admin</p>
</div>

<div class="relative cursor-pointer">
<div class="text-2xl">🔔</div>
<span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1.5 rounded-full">
{{ $unreadNotifications ?? 0 }}
</span>
</div>
</div>
</div>

<div class="grid grid-cols-4 gap-6 mb-8">
<div class="bg-blue-500 text-white p-6 rounded">
<p class="stat-label">Total Visitors</p>
<h2 id="totalVisitors" class="stat-number">{{ $totalVisitors }}</h2>
</div>

<div class="bg-green-500 text-white p-6 rounded">
<p class="stat-label">Total Prisoners</p>
<h2 id="totalPrisoners" class="stat-number">{{ $totalPrisoners }}</h2>
</div>

<div class="bg-emerald-500 text-white p-6 rounded">
<p class="stat-label">Active</p>
<h2 id="activePrisoners" class="stat-number">{{ $activePrisoners }}</h2>
</div>

<div class="bg-gray-600 text-white p-6 rounded">
<p class="stat-label">Released</p>
<h2 id="releasedPrisoners" class="stat-number">{{ $releasedPrisoners }}</h2>
</div>

<div class="bg-yellow-400 text-white p-6 rounded">
<p class="stat-label">Pending</p>
<h2 id="pendingVisits" class="stat-number">{{ $pendingVisits }}</h2>
</div>

<div class="bg-purple-500 text-white p-6 rounded">
<p class="stat-label">Approved</p>
<h2 id="approvedVisits" class="stat-number">{{ $approvedVisits }}</h2>
</div>

<div class="bg-red-500 text-white p-6 rounded">
<p class="stat-label">Rejected</p>
<h2 id="rejectedVisits" class="stat-number">{{ $rejectedVisits }}</h2>
</div>

<div class="bg-gray-400 text-white p-6 rounded">
<p class="stat-label">Cancelled</p>
<h2 id="cancelledVisits" class="stat-number">{{ $cancelledVisits }}</h2>
</div>

<div class="bg-black text-white p-6 rounded">
<p class="stat-label">Expired</p>
<h2 id="expiredVisits" class="stat-number">{{ $expiredVisits ?? 0 }}</h2>
</div>
</div>

<div class="grid grid-cols-3 gap-6 mb-8">
<a href="{{ route('admin.prisoners.index') }}" class="bg-blue-500 text-white p-6 rounded-xl shadow">
<div class="text-3xl mb-2">👮</div>
<h2 class="text-lg font-semibold">Manage Prisoners</h2>
<p id="managePrisonersCount">Total: {{ $totalPrisoners }}</p>
</a>

<a href="{{ route('admin.visitors.index') }}" class="bg-green-500 text-white p-6 rounded-xl shadow">
<div class="text-3xl mb-2">👤</div>
<h2 class="text-lg font-semibold">Manage Visitors</h2>
<p id="manageVisitorsCount">Total: {{ $totalVisitors }}</p>
</a>

<a href="{{ route('admin.visits.index') }}" class="bg-purple-500 text-white p-6 rounded-xl shadow">
<div class="text-3xl mb-2">📅</div>
<h2 class="text-lg font-semibold">Manage Visits</h2>
<p id="manageVisitsCount">Pending: {{ $pendingVisits }}</p>
</a>
</div>

<div class="grid grid-cols-2 gap-6 mb-8">
<div class="bg-white p-6 rounded shadow">
<canvas id="overviewChart"></canvas>
</div>
<div class="bg-white p-6 rounded shadow">
<canvas id="visitPieChart"></canvas>
</div>
</div>

<div class="bg-white p-6 rounded shadow activity-log">

<div class="flex justify-between items-center mb-4">
<h2 class="font-semibold">Recent Activity</h2>

<select id="activityFilter" class="border rounded px-2 py-1 text-sm">
<option value="all">All</option>
<option value="prisoner">Prisoners</option>
<option value="visitor">Visitors</option>
<option value="visit">Visits</option>
</select>
</div>

<div id="recentActivityContainer" class="max-h-96 overflow-y-auto flex flex-col-reverse">

@foreach($recentLogs as $log)
<div class="p-3 border-b flex justify-between fade-in" data-type="{{ $log->type ?? 'all' }}">
<p><b>{{ $log->prisoner->name ?? 'Unknown' }}</b> - {{ $log->action }}</p>

<div class="flex items-center gap-2">
<button onclick="pinActivity(this)" class="text-gray-400 hover:text-yellow-500">📌</button>

<span class="text-xs activity-timestamp" data-time="{{ $log->created_at }}">
{{ $log->created_at->diffForHumans() }}
</span>
</div>
</div>
@endforeach

</div>
</div>

</main>
</div>

<script>
dayjs.extend(dayjs_plugin_relativeTime);

let previousValues = {};

function animateCounter(id,val){
let el=document.getElementById(id);
if(!el) return;
let prev = previousValues[id] ?? val;
previousValues[id] = val;
el.classList.remove('increase','decrease');
if(val > prev) el.classList.add('increase');
if(val < prev) el.classList.add('decrease');
el.classList.add('pulse-update');
let start=0;
let step=Math.ceil(val/30);
let i=setInterval(()=>{
start+=step;
if(start>=val){
start=val;
clearInterval(i);
setTimeout(()=>el.classList.remove('pulse-update','increase','decrease'),500);
}
el.innerText=start;
},30);
}

const overviewChart = new Chart(document.getElementById('overviewChart'),{
type:'bar',
data:{labels:['Visitors','Prisoners','Active','Released'],
datasets:[{data:[{{ $totalVisitors }},{{ $totalPrisoners }},{{ $activePrisoners }},{{ $releasedPrisoners }}],
backgroundColor:['#3b82f6','#22c55e','#10b981','#6b7280']}]}
});

/* ✅ ONLY CHANGE IS HERE */
const visitPieChart = new Chart(document.getElementById('visitPieChart'),{
type:'pie',
data:{labels:['Pending','Approved','Rejected','Cancelled','Expired','Released'],
datasets:[{data:[{{ $pendingVisits }},{{ $approvedVisits }},{{ $rejectedVisits }},{{ $cancelledVisits }},{{ $expiredVisits ?? 0 }},{{ $releasedPrisoners }}],
backgroundColor:['#facc15','#a855f7','#ef4444','#9ca3af','#000000','#6b7280']}]},
options:{
plugins:{
legend:{
position:'bottom'
}
}
}
});

function fetchData(){
axios.get('{{ route("admin.dashboard.data") }}')
.then(res=>{
let d=res.data;

['totalVisitors','totalPrisoners','activePrisoners','releasedPrisoners']
.forEach((id,i)=>animateCounter(id,d.overview[i]));

['pendingVisits','approvedVisits','rejectedVisits','cancelledVisits','expiredVisits']
.forEach((id,i)=>animateCounter(id,d.visits[i]));

visitPieChart.data.datasets[0].data=[
d.visits[0],d.visits[1],d.visits[2],d.visits[3],d.visits[4],d.overview[3]
];
visitPieChart.update();
});
}
setInterval(fetchData,5000);

/* ACTIVITY SYSTEM (UNCHANGED) */
let activityContainer = document.getElementById('recentActivityContainer');
let latestActivityTime = null;
const activitySound = new Audio("https://notificationsounds.com/storage/sounds/file-sounds-1150-pristine.mp3");

function updateActivityTimes(){
document.querySelectorAll('.activity-timestamp').forEach(el=>{
let time = el.getAttribute('data-time');
if(time){
el.innerText = dayjs(time).fromNow();
}
});
}
setInterval(updateActivityTimes,60000);

function pinActivity(btn){
let row = btn.closest('div');
if(row.classList.contains('bg-yellow-100')){
row.classList.remove('bg-yellow-100');
btn.innerText="📌";
}else{
row.classList.add('bg-yellow-100');
btn.innerText="📍";
activityContainer.prepend(row);
}
}

document.getElementById('activityFilter').addEventListener('change',function(){
let val=this.value;
document.querySelectorAll('#recentActivityContainer > div').forEach(row=>{
let type=row.getAttribute('data-type');
row.style.display=(val==='all'||type===val)?'flex':'none';
});
});

function createActivityRow(log){
let div=document.createElement('div');
div.className="p-3 border-b flex justify-between activity-slide-down flash-new";
div.setAttribute('data-type',log.type ?? 'all');

div.innerHTML=`
<p><b>${log.prisoner_name ?? 'Unknown'}</b> - ${log.action}</p>
<div class="flex items-center gap-2">
<button onclick="pinActivity(this)" class="text-gray-400 hover:text-yellow-500">📌</button>
<span class="text-xs activity-timestamp" data-time="${log.created_at}">
${dayjs(log.created_at).fromNow()}
</span>
</div>
<div class="flash-progress"></div>
`;
return div;
}

function fetchActivity(){
axios.get('{{ route("admin.dashboard.activity") }}')
.then(res=>{
let logs=res.data;
if(!logs.length) return;

let newAdded=false;

logs.forEach(log=>{
if(latestActivityTime && dayjs(log.created_at).isSameOrBefore(latestActivityTime)) return;

let row=createActivityRow(log);
activityContainer.prepend(row);
newAdded=true;

if(activityContainer.children.length>20){
activityContainer.removeChild(activityContainer.lastChild);
}

latestActivityTime=log.created_at;
});

if(newAdded){
activitySound.play().catch(()=>{});
}
});
}
setInterval(fetchActivity,5000);
</script>

</body>
</html>