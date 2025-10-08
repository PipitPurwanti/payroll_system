@if(Auth::check())
    @include('partials.sidebar')
    {{-- @include('partials.navbar') --}}
@endif

<div class="dashboard-container">
    <div class="dashboard-content">
        <div class="welcome-box">
            <h2>Welcome {{ Auth::user()->name }} to the PT Karsasoft Bara Technologi payroll application. </h2>
            <div class="summary-cards">
                <div class="card">
                    <div class="card-header"> Location </div>
                    <div class="card-value"> 
                        <a href="https://maps.app.goo.gl/XsGvxwnMc3D8ik5r9" target="_blank"> Open </a> 
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"> Current Date </div>
                    <div class="card-value" id="current-date"> 000 </div>
                </div>
                <div class="card">
                    <div class="card-header">Current Time</div>
                    <div class="card-value"> 
                        <span id="current-time">00:00:00</span>
                    </div>
                </div>   
            </div>


<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

<script>
// Fungsi untuk memperbarui jam
function updateClock() {
    var now = new Date();
    var hours = now.getHours();
    var minutes = now.getMinutes();
    var seconds = now.getSeconds();
    minutes = minutes < 10 ? '0' + minutes : minutes;
    seconds = seconds < 10 ? '0' + seconds : seconds;
    var strTime = hours + ':' + minutes + ':' + seconds;
    document.getElementById('current-time').innerText = strTime;
}

setInterval(updateClock, 1000);
updateClock(); // Memperbarui jam saat halaman pertama kali dimuat

// Fungsi untuk menampilkan tanggal saat ini
function updateDate() {
    var now = new Date();
    var options = { year: 'numeric', month: 'long', day: 'numeric' };
    var currentDate = now.toLocaleDateString('id-ID', options);
    document.getElementById('current-date').innerText = currentDate;
}

updateDate();

// Fungsi untuk menampilkan kalender bulan ini
function renderCalendar() {
    var calendarEl = document.getElementById('calendar');
    var now = new Date();
    var year = now.getFullYear();
    var month = now.getMonth();
    var daysInMonth = new Date(year, month + 1, 0).getDate();
    var firstDay = new Date(year, month, 1).getDay();
    var calendarHTML = '<table><tr>';

    var dayOfWeek = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    for (var i = 0; i < dayOfWeek.length; i++) {
        calendarHTML += '<th>' + dayOfWeek[i] + '</th>';
    }

    calendarHTML += '</tr><tr>';

    for (var i = 0; i < firstDay; i++) {
        calendarHTML += '<td></td>';
    }

    for (var day = 1; day <= daysInMonth; day++) {
        if ((day + firstDay - 1) % 7 == 0) {
            calendarHTML += '</tr><tr>';
        }
        calendarHTML += '<td>' + day + '</td>';
    }

    calendarHTML += '</tr></table>';
    calendarEl.innerHTML = calendarHTML;
}

renderCalendar(); // Menampilkan kalender saat halaman pertama kali dimuat
</script>
