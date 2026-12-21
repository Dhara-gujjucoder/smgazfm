@extends('layouts.module')

@section('custom_style')
    <link href="{{ asset('css/justdemo.css') }}" rel="stylesheet">
@endsection
@section('title')
    {{ $page_title }}
@endsection

@section('content')
<div class="cc-demo">
    <section class="stats">
      <a class="main-boxbg orange-gred-bg" href="#">
        <span class="box-r-arrow"><i class="ti ti-chevron-right"></i></span>
        <span class="boxicon-round-cor"><i class="ti ti-book"></i></span>
        <span class="coun-title-main">
          <h3 id="statTraining">0</h3>
          <div class="box-sib-title">Training</div>
        </span>
      </a>
      <a class="main-boxbg blue-gred-bg" href="#">
        <span class="box-r-arrow"><i class="ti ti-chevron-right"></i></span>
        <span class="boxicon-round-cor"><i class="ti ti-browser-check"></i></span>
        <span class="coun-title-main">
          <h3 id="statCompleted">0</h3>
          <div class="box-sib-title">Completed</div>
        </span>
      </a>
      <a class="main-boxbg black-gred-bg" href="#">
        <span class="box-r-arrow"><i class="ti ti-chevron-right"></i></span>
        <span class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></span>
        <span class="coun-title-main">
          <h3 id="statUpcoming">0</h3>
          <div class="box-sib-title">Upcoming</div>
        </span>
      </a>
      <a class="main-boxbg green-gred-bg" href="#">
        <span class="box-r-arrow"><i class="ti ti-chevron-right"></i></span>
        <span class="boxicon-round-cor"><i class="ti ti-circle-x"></i></span>
        <span class="coun-title-main">
          <h3 id="statCancelled">0</h3>
          <div class="box-sib-title">Cancelled</div>
        </span>
      </a>
    </section>

    <section class="panel">
      <div class="panel-head">
        <h2>Upcoming Schedule</h2>
        <button class="btn-red" type="button"><i class="ti ti-plus"></i> Schedule New Class</button>
      </div>
      <div id="upcomingList"></div>
      <div class="load-wrap">
        <button class="btn-quiet" type="button" id="loadMore">Load More</button>
      </div>
    </section>

    <section class="panel">
      <div class="panel-head">
        <div class="tabs">
          <button type="button" class="on" id="tabCalendar">Calendar View</button>
          <button type="button" id="tabList">List View</button>
        </div>
        <button class="btn-red" type="button"><i class="ti ti-plus"></i> Schedule New Class</button>
      </div>

      <div class="toolbar cal-toolbar">
        <div class="month-block">
          <div class="cal-kicker">Training Schedule</div>
          <div class="month-nav">
            <button class="icon-btn" type="button" id="prevMonth" aria-label="Previous month"><i class="ti ti-chevron-left"></i></button>
            <div class="month-label" id="monthLabel"></div>
            <button class="icon-btn" type="button" id="nextMonth" aria-label="Next month"><i class="ti ti-chevron-right"></i></button>
            <button class="today-btn" type="button" id="todayBtn">Today</button>
          </div>
        </div>
        <div class="filters">
          <div class="filter-field">
            <label>Filter By Class</label>
            <select id="classFilter"><option value="all">All Class</option></select>
          </div>
          <div class="filter-field">
            <label>Filter by Room</label>
            <select id="roomFilter"><option value="all">All Rooms</option></select>
          </div>
          <div class="filter-field">
            <label>Filter by Meeting Type</label>
            <select id="typeFilter">
              <option value="all">All Meetings</option>
              <option value="recurring">Recurring Meeting</option>
              <option value="single">Single Meeting</option>
            </select>
          </div>
          <div class="filter-field">
            <label>Filter by Instructor</label>
            <select id="instructorFilter"><option value="all">All Instructors</option></select>
          </div>
          <div class="filter-field">
            <label>Select from date:</label>
            <input type="date" id="fromDate">
          </div>
          <div class="filter-field">
            <label>Select to date:</label>
            <input type="date" id="toDate">
          </div>
        </div>
      </div>

      <div class="status-row">
        <div class="pills" id="statusPills">
          <button type="button" data-status="scheduled"><i class="swatch scheduled"></i>Scheduled</button>
          <button type="button" data-status="completed"><i class="swatch completed"></i>Completed</button>
          <button type="button" data-status="cancelled"><i class="swatch cancelled"></i>Cancelled</button>
          <button type="button" data-status="draft"><i class="swatch draft"></i>Draft</button>
        </div>
        <p class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.</p>
      </div>
      <div class="cal-legend">
        <span><i class="legend-sq online"></i>Online</span>
        <span><i class="legend-sq location"></i>Location based</span>
        <span><i class="legend-sq multi"></i>Multi-day training</span>
      </div>

      <div class="cal show" id="calendar"></div>
      <div class="list" id="listView"></div>
    </section>
</div>
<script>
    const events = [
      { date: "2026-09-02", time: "8:00 AM", end: "10:00 AM", title: "MSHA Annual Refresher", template: "MSHA Annual Refresher", typeName: "Regulatory", room: "Ray Training Center", site: "Ray Complex", klass: "MSHA Annual Refresher", instructor: "Maria Reynolds", status: "scheduled", kind: "single", color: "#e11d2e", capacity: 24, accepted: 18, pending: 4, decline: 1 },
      { date: "2026-09-03", time: "9:00 AM", end: "12:00 PM", title: "Lockout / Tagout — Authorized Person", template: "Lockout / Tagout", typeName: "Technical", room: "Mission Skills Lab", site: "Mission Complex", klass: "Lockout / Tagout", instructor: "Jose Ramirez", status: "scheduled", kind: "recurring", tag: "Day 1 of 2", color: "#a21caf", capacity: 16, accepted: 12, pending: 2, decline: 1 },
      { date: "2026-09-04", time: "9:00 AM", end: "12:00 PM", title: "Lockout / Tagout — Authorized Person", template: "Lockout / Tagout", typeName: "Technical", room: "Mission Skills Lab", site: "Mission Complex", klass: "Lockout / Tagout", instructor: "Jose Ramirez", status: "scheduled", kind: "recurring", tag: "Day 2 of 2", color: "#a21caf", capacity: 16, accepted: 12, pending: 2, decline: 1 },
      { date: "2026-09-08", time: "10:00 AM", end: "11:30 AM", title: "Supervisor Leadership Essentials", template: "Supervisor Leadership", typeName: "Leadership", room: "Online", site: "All Sites", klass: "Supervisor Leadership", instructor: "Danny Garcia", status: "scheduled", kind: "single", color: "#7c3aed", capacity: 40, accepted: 31, pending: 6, decline: 2 },
      { date: "2026-09-10", time: "8:00 AM", end: "11:00 AM", title: "Haul Truck Practical Assessment", template: "Haul Truck Operator", typeName: "Task Specific", room: "Ray Field Training Pad", site: "Ray Complex", klass: "Haul Truck Operator", instructor: "Mike Jones", status: "completed", kind: "single", color: "#e11d2e", capacity: 8, accepted: 8, pending: 0, decline: 0 },
      { date: "2026-09-11", time: "1:00 PM", end: "2:00 PM", title: "Copper Core Reporting Basics", template: "Reporting Basics", typeName: "Software / IT", room: "Online", site: "Hayden Operations", klass: "Reporting Basics", instructor: "Elena Martinez", status: "scheduled", kind: "single", color: "#d97706", capacity: 30, accepted: 14, pending: 9, decline: 1 },
      { date: "2026-09-15", time: "9:30 AM", end: "11:00 AM", title: "Respectful Workplace", template: "Respectful Workplace", typeName: "HR", room: "Online", site: "Silver Bell", klass: "Respectful Workplace", instructor: "Maria Reynolds", status: "completed", kind: "single", color: "#7c3aed", capacity: 50, accepted: 47, pending: 0, decline: 1 },
      { date: "2026-09-17", time: "7:30 AM", end: "4:00 PM", title: "New Miner Training", template: "New Miner Training", typeName: "Regulatory", room: "Mission Training Center", site: "Mission Complex", klass: "New Miner Training", instructor: "Jose Ramirez", status: "scheduled", kind: "recurring", tag: "Day 1 of 2", color: "#e11d2e", capacity: 20, accepted: 16, pending: 3, decline: 1 },
      { date: "2026-09-18", time: "7:30 AM", end: "4:00 PM", title: "New Miner Training", template: "New Miner Training", typeName: "Regulatory", room: "Mission Training Center", site: "Mission Complex", klass: "New Miner Training", instructor: "Jose Ramirez", status: "cancelled", kind: "recurring", tag: "Day 2 of 2", color: "#667085", capacity: 20, accepted: 0, pending: 0, decline: 0 },
      { date: "2026-09-23", time: "1:00 PM", end: "3:00 PM", title: "Spill Prevention & Response", template: "Spill Prevention", typeName: "Environmental", room: "Hayden Operations", site: "Hayden Operations", klass: "Spill Prevention", instructor: "Mike Jones", status: "scheduled", kind: "single", color: "#059669", capacity: 18, accepted: 11, pending: 4, decline: 1 },
      { date: "2026-09-24", time: "10:00 AM", end: "12:00 PM", title: "Working at Heights Refresher", template: "Working at Heights", typeName: "Technical", room: "Silver Bell Training Room", site: "Silver Bell", klass: "Working at Heights", instructor: "Danny Garcia", status: "draft", kind: "single", color: "#3f3f46", capacity: 12, accepted: 0, pending: 0, decline: 0 },
      { date: "2026-09-25", time: "8:00 AM", end: "10:00 AM", title: "Fire Extinguisher Practical", template: "Fire Extinguisher", typeName: "Regulatory", room: "Ray Training Center", site: "Ray Complex", klass: "Fire Extinguisher", instructor: "Maria Reynolds", status: "scheduled", kind: "single", color: "#e11d2e", capacity: 16, accepted: 9, pending: 3, decline: 1 },
      { date: "2026-09-29", time: "9:00 AM", end: "10:30 AM", title: "New Employee Orientation", template: "New Employee Orientation", typeName: "HR", room: "Online", site: "All Sites", klass: "New Employee Orientation", instructor: "Elena Martinez", status: "scheduled", kind: "single", color: "#7c3aed", capacity: 35, accepted: 22, pending: 8, decline: 2 },
      { date: "2026-09-30", time: "7:00 AM", end: "9:00 AM", title: "Water Truck Route Safety Practical", template: "Water Truck Operator", typeName: "Task Specific", room: "Ray Field Training Pad", site: "Ray Complex", klass: "Water Truck Operator", instructor: "Mike Jones", status: "scheduled", kind: "single", color: "#d97706", capacity: 10, accepted: 6, pending: 2, decline: 0 },
      { date: "2026-10-02", time: "9:00 AM", end: "12:00 PM", title: "Confined Space Entry", template: "Confined Space Entry", typeName: "Regulatory", room: "Mission Skills Lab", site: "Mission Complex", klass: "Confined Space Entry", instructor: "Jose Ramirez", status: "scheduled", kind: "recurring", tag: "Day 1 of 2", color: "#a21caf", capacity: 12, accepted: 7, pending: 3, decline: 1 },
      { date: "2026-10-06", time: "8:00 AM", end: "11:00 AM", title: "Confined Space Entry", template: "Confined Space Entry", typeName: "Regulatory", room: "Ray Training Center", site: "Ray Complex", klass: "Confined Space Entry", instructor: "Maria Reynolds", status: "scheduled", kind: "single", color: "#e11d2e", capacity: 14, accepted: 6, pending: 5, decline: 1 }
    ];

    const today = new Date();
    let cursor = new Date(today.getFullYear(), today.getMonth(), 1);
    const selectedStatuses = new Set();
    let upcomingPage = 1;
    const upcomingPageSize = 3;
    const calendarEl = document.getElementById("calendar");
    const listEl = document.getElementById("listView");
    const monthLabel = document.getElementById("monthLabel");

    function unique(key) { return [...new Set(events.map(e => e[key]))].sort(); }
    function fillSelect(id, values) {
      const sel = document.getElementById(id);
      values.forEach(v => {
        const opt = document.createElement("option");
        opt.value = v;
        opt.textContent = v;
        sel.appendChild(opt);
      });
    }
    fillSelect("classFilter", unique("klass"));
    fillSelect("roomFilter", unique("room"));
    fillSelect("instructorFilter", unique("instructor"));

    function selected(id) { return document.getElementById(id).value; }
    function iso(d) {
      return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
    }
    function prettyDate(isoDate) {
      const [y, m, d] = isoDate.split("-").map(Number);
      return new Date(y, m - 1, d).toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" });
    }
    function filtered() {
      const from = document.getElementById("fromDate").value;
      const to = document.getElementById("toDate").value;
      return events.filter(e => {
        if (selectedStatuses.size && !selectedStatuses.has(e.status)) return false;
        if (selected("classFilter") !== "all" && e.klass !== selected("classFilter")) return false;
        if (selected("roomFilter") !== "all" && e.room !== selected("roomFilter")) return false;
        if (selected("typeFilter") !== "all" && e.kind !== selected("typeFilter")) return false;
        if (selected("instructorFilter") !== "all" && e.instructor !== selected("instructorFilter")) return false;
        if (from && e.date < from) return false;
        if (to && e.date > to) return false;
        return true;
      });
    }
    function actionButtons(ev) {
      const recurring = ev.kind === "recurring" ? `<button class="a-sky" type="button">Recurring</button>` : "";
      return `
        <button class="a-brown" type="button">Capacity</button>
        <button class="a-sky" type="button">Add Learner</button>
        <button class="a-ink" type="button">Invite</button>
        <button class="a-orange" type="button">Edit</button>
        <button class="a-ink" type="button">Delete</button>
        <button class="a-red" type="button">Cancel</button>
        ${recurring}
        <button class="a-ink" type="button">View</button>`;
    }
    function sessionCard(ev) {
      return `
        <article class="session ${ev.status}">
          <div class="session-icon" style="color:${ev.color}"><i class="ti ti-calendar-event"></i></div>
          <div>
            <h3>${ev.title} ${statusPill(ev.status)}${ev.tag ? `<span class="tag">${ev.tag}</span>` : ""}</h3>
            <div class="type-line"><b>${ev.template}</b> -> ${ev.typeName}</div>
            <div class="meta">
              <span><i class="ti ti-calendar-time"></i>${prettyDate(ev.date)}</span>
              <span><i class="ti ti-clock-hour-3"></i>${ev.time}-${ev.end}</span>
              <span><i class="ti ti-user"></i>${ev.instructor}</span>
              <span><i class="ti ti-map-pin"></i>${ev.room === "Online" ? "Online" : ev.room}</span>
            </div>
          </div>
          <div class="counts">
            <span>Capacity<strong>${ev.capacity}</strong></span>
            <span class="acc">Accept<strong>${ev.accepted}</strong></span>
            <span class="pen">Pending<strong>${ev.pending}</strong></span>
            <span class="dec">Decline<strong>${ev.decline}</strong></span>
          </div>
          <div class="actions">${actionButtons(ev)}</div>
        </article>`;
    }
    function statusPill(status) {
      const map = {
        scheduled: ["info", "Scheduled"],
        completed: ["good", "Completed"],
        cancelled: ["bad", "Cancelled"],
        draft: ["", "Draft"]
      };
      const [cls, label] = map[status] || ["", status];
      return `<span class="cc-pill ${cls}">${label}</span>`;
    }
    function rosterRow(ev) {
      const place = ev.room === "Online" ? "<strong>Online</strong>" : ev.room;
      return `
        <div class="cc-roster-row ${ev.status}">
          <div class="cc-class">
            <span class="cc-mark" style="color:${ev.color};background:color-mix(in srgb, ${ev.color} 12%, white)"><i class="ti ti-calendar-event"></i></span>
            <div>
              <div class="cc-title">${ev.title} ${statusPill(ev.status)}${ev.tag ? `<span class="cc-pill">${ev.tag}</span>` : ""}</div>
              <div class="cc-sub"><b>${ev.template}</b> -> ${ev.typeName}</div>
            </div>
          </div>
          <div class="cc-stack">
            <span><i class="ti ti-calendar-time"></i>${prettyDate(ev.date)}</span>
            <span><i class="ti ti-clock-hour-3"></i>${ev.time}-${ev.end}</span>
          </div>
          <div class="cc-stack"><span><i class="ti ti-user"></i>${ev.instructor}</span></div>
          <div class="cc-stack"><span><i class="ti ti-map-pin"></i>${place}</span></div>
          <div class="cc-enroll">
            <span class="cc-pill">Capacity <strong>${ev.capacity}</strong></span>
            <span class="cc-pill good">Accept <strong>${ev.accepted}</strong></span>
            <span class="cc-pill warn">Pending <strong>${ev.pending}</strong></span>
            <span class="cc-pill bad">Decline <strong>${ev.decline}</strong></span>
          </div>
          <div class="cc-actions">${actionButtons(ev)}</div>
        </div>`;
    }
    function rosterTable(rows) {
      if (!rows.length) return `<div class="empty">No Schedule Found.</div>`;
      return `
        <div class="cc-roster">
          <div class="cc-roster-row cc-roster-head">
            <span>Class</span><span>Schedule</span><span>Instructor</span><span>Location</span><span>Enrollment</span><span>Actions</span>
          </div>
          ${rows.map(rosterRow).join("")}
        </div>`;
    }
    function renderStats() {
      document.getElementById("statTraining").textContent = events.length;
      document.getElementById("statCompleted").textContent = events.filter(e => e.status === "completed").length;
      document.getElementById("statUpcoming").textContent = events.filter(e => e.status === "scheduled").length;
      document.getElementById("statCancelled").textContent = events.filter(e => e.status === "cancelled").length;
    }
    function renderCalendar() {
      const names = ["January","February","March","April","May","June","July","August","September","October","November","December"];
      monthLabel.textContent = `${names[cursor.getMonth()]} ${cursor.getFullYear()}`;
      const first = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
      const start = new Date(first);
      start.setDate(1 - first.getDay());
      const visible = filtered();
      calendarEl.innerHTML = ["SUN","MON","TUE","WED","THU","FRI","SAT"].map(d => `<div class="dow">${d}</div>`).join("");
      for (let i = 0; i < 42; i++) {
        const day = new Date(start);
        day.setDate(start.getDate() + i);
        const key = iso(day);
        const cell = document.createElement("div");
        cell.className = "day" + (day.getMonth() === cursor.getMonth() ? "" : " out") + (key === iso(today) ? " today" : "");
        cell.innerHTML = `<div class="num-row"><div class="num">${day.getDate()}</div>${key === iso(today) ? '<span class="today-tag">TODAY</span>' : ""}</div>`;
        visible.filter(e => e.date === key).forEach(ev => {
          const btn = document.createElement("button");
          btn.className = "event";
          btn.type = "button";
          btn.style.background = ev.color;
          btn.innerHTML = `<span class="t">${ev.time}</span><span class="n">${ev.title}</span><span class="r">${ev.room}</span>${ev.tag ? `<span class="chip">${ev.tag}</span>` : ""}`;
          cell.appendChild(btn);
        });
        calendarEl.appendChild(cell);
      }
    }
    function renderList() {
      const rows = filtered().slice().sort((a, b) => a.date.localeCompare(b.date) || a.time.localeCompare(b.time));
      listEl.innerHTML = rosterTable(rows);
    }
    function renderUpcoming() {
      const todayKey = iso(today);
      const byDate = (a, b) => a.date.localeCompare(b.date) || a.time.localeCompare(b.time);
      const scheduled = events.filter(e => e.status === "scheduled" && e.date > todayKey).sort(byDate);
      const featured = [
        scheduled[0],
        events.find(e => e.status === "completed"),
        events.find(e => e.status === "cancelled"),
        events.find(e => e.status === "draft")
      ].filter(Boolean);
      const rows = featured.concat(scheduled.filter(e => !featured.includes(e)));
      const shown = rows.slice(0, featured.length + (upcomingPage - 1) * upcomingPageSize);
      document.getElementById("upcomingList").innerHTML = shown.length ? shown.map(sessionCard).join("") : `<div class="empty">No Schedule Found.</div>`;
      document.getElementById("loadMore").style.display = shown.length < rows.length ? "inline-flex" : "none";
    }
    function render() { renderStats(); renderCalendar(); renderList(); renderUpcoming(); }

    document.getElementById("prevMonth").onclick = () => { cursor.setMonth(cursor.getMonth() - 1); renderCalendar(); };
    document.getElementById("nextMonth").onclick = () => { cursor.setMonth(cursor.getMonth() + 1); renderCalendar(); };
    document.getElementById("todayBtn").onclick = () => { cursor = new Date(today.getFullYear(), today.getMonth(), 1); renderCalendar(); };
    document.getElementById("tabCalendar").onclick = () => {
      document.getElementById("tabCalendar").classList.add("on");
      document.getElementById("tabList").classList.remove("on");
      calendarEl.classList.add("show");
      listEl.classList.remove("show");
    };
    document.getElementById("tabList").onclick = () => {
      document.getElementById("tabList").classList.add("on");
      document.getElementById("tabCalendar").classList.remove("on");
      calendarEl.classList.remove("show");
      listEl.classList.add("show");
    };
    document.getElementById("statusPills").addEventListener("click", (e) => {
      const btn = e.target.closest("button");
      if (!btn) return;
      const key = btn.dataset.status;
      if (selectedStatuses.has(key)) selectedStatuses.delete(key); else selectedStatuses.add(key);
      btn.classList.toggle("on", selectedStatuses.has(key));
      renderCalendar();
      renderList();
    });
    document.getElementById("loadMore").onclick = () => { upcomingPage += 1; renderUpcoming(); };
    ["classFilter","roomFilter","typeFilter","instructorFilter","fromDate","toDate"].forEach(id => {
      document.getElementById(id).addEventListener("change", () => { renderCalendar(); renderList(); });
    });
    render();
</script>
@endsection
