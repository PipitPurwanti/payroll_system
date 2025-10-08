<link href="./css/sidebar.css"  rel="stylesheet">

<div class="sidebar">
  <!-- Sidebar content -->
</div>

 <!-- =============Sidebar Start================ -->
 <div class="sidebar">
      <div class="logo">
        <span></span>
        <img src="./images/logopayrol.png" alt="Pipit Logo" />
        <span></span>
      </div>
      <ul class="side-menu">
        <li>
          <a href="{{Route('dashboard')}}">
            <img src="{{ asset ('images/icons/dashboard.png') }}" alt="Dashboard Icon" class="icon">
            Dashboard
          </a>
        </li>

        <li>
          <a href="{{route('employee-index') }}">
            <img src="{{ asset ('images/icons/employee.png') }}" alt="Employee Icon" class="icon">
            Employee Data
          </a>
        </li>

        <li>
          <a href="{{ route('overtime.index') }}"> <!-- Update this line -->
              <img src="{{ asset('images/icons/overtime.png') }}" alt="Overtime Icon" class="icon">
              Overtime
          </a>
      </li>

      <li>
        <a href="{{ route('absences.index') }}">
          <img src="{{ asset('images/icons/absen.png') }}" alt="Absence Icon" class="icon">
          Absence
        </a>
      </li>

        <li>
          <a href="{{ route('payrolldata.index') }}">
            <img src="{{ asset ('images/icons/payroll.png') }}" alt="Payroll Icon" class="icon">
            Payroll
          </a>
        </li>
        
          <li>
            <a href="{{ route('logout') }}">
              <img src="{{ asset ('images/icons/logout.png') }}" alt="Logout Icon" class="icon">
              Logout
            </a>
          </li>

        </ul>
      </div>
    </div>
    <!-- =============Sidebar Close================ -->

<script>
  "use strict";

    // links
    const sideLInksEl = document.querySelectorAll(
      ".sidebar .side-menu li a:not(.logout)",
    );

    sideLInksEl.forEach((links) => {
      const li = links.parentElement;
      links.addEventListener("click", () => {
        sideLInksEl.forEach((i) => {
          i.parentElement.classList.remove("active");
        });
        li.classList.add("active");
      });
    });

    // sidebar
    const menuBar = document.querySelector(".content nav .bx.bx-menu");
    const sideBarEl = document.querySelector(".sidebar");

    // menus
    menuBar.addEventListener("click", () => {
      sideBarEl.classList.toggle("close");
    });

    const searchbtn = document.querySelector(
      ".content nav form .form-input button",
    );
    const searchIcon = document.querySelector(
      ".content nav form .form-input button .bx",
    );
    const searchForm = document.querySelector(".content nav form");

    searchbtn.addEventListener("click", function (e) {
      if (window.innerWidth < 576) {
        e.preventDefault;
        searchForm.classList.toggle("show");

        if (searchForm.classList.contains("show")) {
          searchIcon.classList.replace("bx-search", "bx-x");
        } else {
          searchIcon.classList.replace("bx-x", "bx-search");
        }
      }
    });

    // resize
    window.addEventListener("resize", () => {
      if (window.innerWidth < 768) {
        sideBarEl.classList.add("close");
      } else {
        sideBarEl.classList.remove("close");
      }
    });

    // dark and light mode
    const darkEl = document.querySelector(".side-menu ul li a");
    const darkIcon = document.querySelector(".side-menu ul li .bx.bx-moon");

    darkEl.addEventListener("click", () => {
      document.body.classList.toggle("dark");

      if (document.body.classList.contains("dark")) {
        darkIcon.classList.replace("bx-moon", "bx-sun");
      } else {
        darkIcon.classList.replace("bx-sun", "bx-moon");
      }
      });
</script>
