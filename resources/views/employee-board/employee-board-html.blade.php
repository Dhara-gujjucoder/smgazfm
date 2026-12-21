@extends('layouts.employee-board')

@section('title')
Employee Board
@endsection

<!-- Custom Style Section -->
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link href="{{ asset('css/employee-board.css') }}" rel="stylesheet">
<link href="{{ asset('css/employee-board-responsive.css') }}" rel="stylesheet">
@endsection

<!-- Content Section -->
@section('content')
<div class="public-employee-board">
  <header>
    <div class="public-board-container">
      <a class="public-board-brand" href="{{ url('/employee-board') }}">
        <img src="{{ asset('images/logos-ass.png') }}" alt="ASARCO">
        <!-- <span>
          <strong>Employee Board</strong>
          <small>COPPER CORE COMMUNICATIONS</small>
        </span> -->
      </a>
      <div class="public-board-actions">
        <button type="button" class="login-language" aria-label="Español"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
            <path d="M3.6 9h16.8" />
            <path d="M3.6 15h16.8" />
            <path d="M11.5 3a17 17 0 0 0 0 18" />
            <path d="M12.5 3a17 17 0 0 1 0 18" />
          </svg><span>Español</span></button>
        <a class="secondary-button" href="{{ route('login') }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"></path><path d="M8 9h8M8 13h5"></path></svg> <span>Employee Communication</span></a>
        <a class="primary-button" href="{{ route('login') }}"><span>Copper Core Sign in</span> <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M14 7l5 5-5 5"></path>
          </svg></a>
      </div>
    </div>
  </header>

  <section class="public-board-hero">
    <div class="public-board-container">
      <div>
        <div class="eyebrow">ASARCO EMPLOYEE COMMUNICATIONS</div>
        <h1>What's happening across ASARCO</h1>
        <p>Company announcements, employee recognitions, safety messages and other updates to make your work life easier... all in one place.</p>
      </div>
      <div>
        <span class="annou-cls">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
            <path d="m9 12 2 2 4-4"></path>
          </svg>
          <div class="rating-cls">
            <strong>Ray Mining</strong>
            <small>10 active announcements</small>
          </div>
        </span>
        <span>
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M7 10v11H3V10h4Z"></path>
            <path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path>
          </svg>
          <div class="rating-cls">
            <strong>Hayden Operations</strong>
            <small>2 new announcements</small>
          </div>
        </span>
      </div>
    </div>
  </section>

  <div class="public-board-content">
    <div class="employee-board-toolbar">
      <div class="employee-board-filters">
        <label class="inline-search">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3-3"></path></svg>
          <input type="search" placeholder="Search employee updates...">
        </label>
        <select>
          <option>All</option>
          <option>Community</option>
          <option>Recognition</option>
          <option>Safety</option>
          <option>Explore</option>
        </select>
        <select>
          <option>All Sites</option>
          <option>Ray Mining</option>
          <option>Hayden Operations</option>
          <option>Mission</option>
        </select>
      </div>
      <button type="button" class="employee-sidebar-toggle" id="employeeSidebarToggle" aria-label="Open sidebar">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M15 4v16"></path></svg>
      </button>
    </div>

    <div class="employee-board-layout">
      <div class="employee-social-feed">

        <article class="employee-board-post pinned">
          <header>
            <span class="employee-post-avatar red">MR</span>
            <span>
              <strong>Maria Reynolds</strong>
              <small>Human Resources · Ray · Today · 10:35 AM</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill bad" href="javascript:void(0)">Announcement</a>
              <a class="employee-post-pinned" href="javascript:void(0)"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg> Pinned</a>
            </span>
          </header>
          <div class="employee-post-image">
            <div class="swiper employee-post-swiper">
              <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="{{ asset('images/logos-ass.png') }}" alt="ASARCO logo"></div>
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1600&q=80" alt="Ray Employee Appreciation BBQ"></div>
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80" alt="Employees at Ray BBQ"></div>
              </div>
              <div class="swiper-button-prev" aria-label="Previous image"></div>
              <div class="swiper-button-next" aria-label="Next image"></div>
            </div>
          </div>
          <div class="employee-post-content">
            <h2>You're invited: Ray Employee Appreciation BBQ</h2>
            <p>Join us for an afternoon of food, music and time together away from the work area. Employees may bring their immediate family. Please let your supervisor <a href="{{ route('login') }}">know your expected attendance</a> so the <a href="{{ route('login') }}">HR Team</a> can plan catering.</p>
            <div class="employee-post-callout red">
             <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18M8 15h.01M12 15h.01M16 15h.01"></path></svg>
              Friday, September 18 · 4:00–7:00 PM · Ray Recreation Area
            </div>
            <div class="employee-post-audience">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="3.5"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg> All Ray employees
            </div>
          </div>
          <div class="employee-post-replies">
            <header>
              <span>
                <strong>2 replies</strong>
                <small>Named ASARCO employees</small>
              </span>
            </header>
            <div class="employee-post-reply">
              <span class="employee-post-avatar blue">DG</span>
              <div>
                <header>
                  <strong>Danny Garcia</strong>
                  <small>Haul Truck Operator · 32 min ago</small>
                </header>
                <p>Thank you for organizing this. The night-shift crew is looking forward to it!</p>
              </div>
            </div>
            <div class="employee-post-reply">
              <span class="employee-post-avatar blue">LC</span>
              <div>
                <header>
                  <strong>Lauren Chavez</strong>
                  <small>Maintenance Planner · 18 min ago</small>
                </header>
                <p>Will the shuttle run from the main employee lot?</p>
              </div>
            </div>
            <div class="employee-comment-composer">
              <span class="employee-post-avatar blue">YO</span>
              <label>
                <input type="text" placeholder="Write a comment...">
                <span class="employee-comment-tools">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M22 2 11 13" stroke="#2563eb" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M22 2 15 22l-4-9-9-4L22 2Z" stroke="#4b5563" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </label>
            </div>
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 241</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 2</button>
            </div>
          </footer>
        </article>

        <article class="employee-board-post">
          <header>
            <span class="employee-post-avatar orange">RM</span>
            <span>
              <strong>Robert Miller</strong>
              <small>Maintenance Manager · Mission · 5h ago</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill warn" href="javascript:void(0)">RECOGNITION</a>
            </span>
          </header>
          <div class="employee-post-image">
            <div class="swiper employee-post-swiper">
              <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1400&q=80" alt="Mission Mill crew recognized for a safe outage restart"></div>
              </div>
              <div class="swiper-button-prev" aria-label="Previous image"></div>
              <div class="swiper-button-next" aria-label="Next image"></div>
            </div>
          </div>
          <div class="employee-post-content">
            <h2>Mission Mill crew recognized for a safe outage restart</h2>
            <p>Congratulations to the Mill team maintenance and operational team for completing the planned outage safely along with track cleaning elsewhere and plant wash down activities. Thank you for looking out for one another from shutdown through startup.</p>
            <div class="employee-topic-pills">
              <a class="safety" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path></svg> Safety</a>
              <a class="execution" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg> Teamwork</a>
              <a class="excellence" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.4 6.9H21l-5.4 4 2.1 6.6L12 16.8 6.3 20.5l2.1-6.6L3 9.9h6.6L12 3Z"></path></svg> Operational Excellence</a>
            </div>
          </div>
          <div class="employee-post-replies">
            <header>
              <span>
                <strong>1 reply</strong>
                <small>Named ASARCO employees</small>
              </span>
            </header>
            <div class="employee-post-reply">
              <span class="employee-post-avatar green">ST</span>
              <div>
                <header>
                  <strong>Sarah Thompson</strong>
                  <small>18 min ago</small>
                </header>
                <p>Well done everyone! Keep up the great work and stay safe.</p>
              </div>
            </div>
           
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 26</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 0</button>
              <button class="employee-reply-gate"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"></path><path d="M8 9h8M8 13h5"></path></svg>Sign in as an employee to reply</button>
            </div>
          </footer>
        </article>

        <article class="employee-board-post">
          <header>
            <span class="employee-post-avatar red">MR</span>
            <span>
              <strong>Maria Reynolds</strong>
              <small>HR Director · Ray · Yesterday</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill bad" href="javascript:void(0)">COMMUNITY</a>
            </span>
          </header>
          <div class="employee-post-content">
            <h2>Ray Family Safety Day — Saturday, September 12</h2>
            <p>The wait is over! Join us at Ray Family Safety Day for safety demonstrations, equipment tours, food and family activities. Please refer to the flyer below for more information and to RSVP for the event.</p>
            <a class="employee-post-file" href="javascript:void(0)">
              <span class="file-icon">PDF</span>
              <span>
                <strong>September 12, 2024 – 1st Annual Ray Family Safety Day</strong>
                <small>September 12th Event Safety Flyer.pdf</small>
              </span>
            </a>
            <div class="employee-post-callout red">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18M8 15h.01M12 15h.01M16 15h.01"></path></svg>
              Saturday, September 12 · Ray community center · 9:00 AM
            </div>
            <div class="employee-post-audience">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="3.5"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg> Open to Ray employees and families
            </div>
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 28</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 4</button>
                  <button class="employee-reply-gate"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"></path><path d="M8 9h8M8 13h5"></path></svg>Sign in as an employee to reply</button>
            </div>
          </footer>
        </article>

        <article class="employee-board-post">
          <header>
            <span class="employee-post-avatar green">ST</span>
            <span>
              <strong>Sarah Thompson</strong>
              <small>General Manager · Ray · 1d ago</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill warn" href="javascript:void(0)">RECOGNITION</a>
            </span>
          </header>
          <div class="employee-post-content">
            <h2>Recognizing Luiz Ortega and the Ray Haulage Team</h2>
            <p>A huge thank you to Luiz and the team for their hard work. For identifying a potentially dangerous condition, stopping work and establishing a safe zone before operations resumed. It is great to see this dedication.</p>
            <div class="employee-topic-pills">
              <a class="safety" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path></svg> Safety</a>
              <a class="execution" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg> Teamwork</a>
              <a class="leadership" href="javascript:void(0)"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v4M8 21h8M7 10a5 5 0 0 1 10 0v7H7v-7Z"></path></svg> Leadership</a>
            </div>
          </div>
          <div class="employee-post-replies">
            <header>
              <span>
                <strong>1 reply</strong>
                <small>Named ASARCO employees</small>
              </span>
            </header>
            <div class="employee-post-reply">
              <span class="employee-post-avatar orange">JO</span>
              <div>
                <header>
                  <strong>Janet Orange</strong>
                  <small>Superintendent Maintenance · 40 min ago</small>
                </header>
                <p>Great work from the team, leadership starting at every level is what we need.</p>
              </div>
            </div>
            <div class="employee-comment-composer">
              <span class="employee-post-avatar blue">YO</span>
              <label>
                <input type="text" placeholder="Write a comment...">
                <span class="employee-comment-tools">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M22 2 11 13" stroke="#2563eb" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M22 2 15 22l-4-9-9-4L22 2Z" stroke="#4b5563" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </label>
            </div>
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 35</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 1</button>
            </div>
          </footer>
        </article>

        <article class="employee-board-post">
          <header>
            <span class="employee-post-avatar blue">AT</span>
            <span>
              <strong>Angela Torres</strong>
              <small>HSE Specialist · Hayden · 2d ago</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill info" href="javascript:void(0)">SAFETY</a>
            </span>
          </header>
          <div class="employee-post-content">
            <h2>New hydration stations are now available across Hayden Operations</h2>
            <p>New additional hydration stations have been placed near the lunchrooms, workshops, and around gates. Please make sure to use this station and inform HSE if they are empty or <a href="">damaged to ensure they stay operational.</a></p>
            <ul>
              <li>New additional hydration stations</li>
              <li>been placed near the lunchrooms</li>
            </ul>
            <div class="employee-post-callout red">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v6M8 9h8l-1 11H9L8 9Z"></path><path d="M7 9a5 5 0 0 1 10 0"></path></svg>
              Lunchrooms · Workshops · Gates
            </div>
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 12</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 0</button>
                  <button class="employee-reply-gate"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"></path><path d="M8 9h8M8 13h5"></path></svg>Sign in as an employee to reply</button>
            </div>
          </footer>
        </article>

        <article class="employee-board-post">
          <header>
            <span class="employee-post-avatar blue">JM</span>
            <span>
              <strong>Jason Miller</strong>
              <small>Corporate Safety · All Sites · Aug 22 · 1:20 PM</small>
            </span>
            <span class="employee-post-tags">
              <a class="status-pill info" href="javascript:void(0)">Quick Poll</a>
            </span>
          </header>
          <div class="employee-post-content">
            <h2>Choose September's toolbox-talk focus</h2>
            <p>Help the Safety Team prioritize the next employee communication. Select the topic that would be most useful for your crew.</p>
            <div class="employee-board-poll">
              <span class="employee-poll-head">
                <small>QUICK POLL</small>
                <b>Thanks — your response is recorded.</b>
              </span>
              <button type="button" class="is-selected"><i>A</i><span>Mobile equipment blind spots</span><b>38%</b></button>
              <button type="button"><i>B</i><span>Heat-stress warning signs</span><b>27%</b></button>
              <button type="button"><i>C</i><span>Hand safety and line of fire</span><b>22%</b></button>
              <button type="button"><i>D</i><span>Emergency communication</span><b>13%</b></button>
              <div class="employee-post-audience">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="3.5"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg> All employees
              </div>
            </div>
          </div>
          <footer>
            <div>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10h4Z"></path><path d="M7 19h9.5a3 3 0 0 0 2.9-2.3l1.2-5A3 3 0 0 0 17.7 8H14l.5-3.1A2.5 2.5 0 0 0 12 2l-5 8v9Z"></path></svg> 74</button>
              <button type="button"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 14V3H3v11h4Z"></path><path d="M7 5h9.5a3 3 0 0 1 2.9 2.3l1.2 5a3 3 0 0 1-2.9 3.7H14l.5 3.1A2.5 2.5 0 0 1 12 22l-5-8V5Z"></path></svg> 0</button>
              <span class="employee-replies-closed"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path><path d="m9 12 2 2 4-4"></path></svg> Replies closed by publisher</span>
            </div>
          </footer>
        </article>

        <div class="employee-feed-loader" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </div>

      </div>

      <aside class="employee-board-sidebar" id="employeeBoardSidebar">
        <div class="employee-sidebar-head">
          <strong>Menu</strong>
          <button type="button" class="employee-sidebar-close" id="employeeSidebarClose" aria-label="Close sidebar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"></path></svg>
          </button>
        </div>
        <section class="employee-board-access-card">
          <span class="icon-tile blue">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path><path d="m9 12 2 2 4-4"></path></svg>
          </span>
          <div>
            <small>PUBLIC ACCESS</small>
            <h3>Open viewing · named replies</h3>
            <p>Anyone can view and react to board posts. Replies require a signed-in ASARCO employee profile; anonymous and contractor replies are blocked.</p>
          </div>
        </section>

        <section class="employee-board-quick-actions">
          <div class="eyebrow">EMPLOYEE VOICE</div>
          <h3>See it. Say it. Improve it.</h3>
          <a href="{{ route('login') }}">
            <span class="mini-icon red"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4M12 17h.01M10.3 4.3 2.6 18a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0Z"></path></svg></span>
            <span>
              <strong>Report a Near Miss</strong>
              <small>Unsafe condition, close call or hazard</small>
            </span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
          </a>
          <a href="{{ route('login') }}">
            <span class="mini-icon green"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 1 4 12.5V17H8v-2.5A7 7 0 0 1 12 2Z"></path></svg></span>
            <span>
              <strong>Submit an Idea</strong>
              <small>Share a workplace improvement</small>
            </span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
          </a>
          <a href="{{ route('login') }}">
            <span class="mini-icon orange"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.4 6.9H21l-5.4 4 2.1 6.6L12 16.8 6.3 20.5l2.1-6.6L3 9.9h6.6L12 3Z"></path></svg></span>
            <span>
              <strong>Recognize a Coworker</strong>
              <small>Nominate great work</small>
            </span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
          </a>
          <a href="{{ route('login') }}">
            <span class="mini-icon blue"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="2.2"></circle><circle cx="16" cy="8" r="2.2"></circle><circle cx="8" cy="16" r="2.2"></circle><circle cx="16" cy="16" r="2.2"></circle></svg></span>
            <span>
              <strong>Communication Center</strong>
              <small>View all four employee services</small>
            </span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
          </a>
        </section>

        <section>
          <div class="employee-board-stats">
            <span><small>Board posts</small><strong>18</strong></span>
            <span><small>Employees reached</small><strong>4,906</strong></span>
            <span><small>Reactions this month</small><strong>1,284</strong></span>
            <span><small>Active polls</small><strong>3</strong></span>
          </div>
        </section>
      </aside>
    </div>
    <div class="employee-sidebar-overlay" id="employeeSidebarOverlay"></div>
  </div>

  <footer>
    <div class="public-board-container">
      <span>© {{ date('Y') }} ASARCO Employee Communication · Vision prototype</span>
      <span>Demonstration content only · No employee data is collected</span>
    </div>
  </footer>
</div>
@endsection

<!-- Script Section -->
@section('script')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  (function () {
    var toggle = document.getElementById('employeeSidebarToggle');
    var closeBtn = document.getElementById('employeeSidebarClose');
    var overlay = document.getElementById('employeeSidebarOverlay');
    function openSidebar() { document.body.classList.add('employee-sidebar-open'); }
    function closeSidebar() { document.body.classList.remove('employee-sidebar-open'); }
    if (toggle) toggle.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.employee-post-swiper').forEach(function (el) {
      var count = el.querySelectorAll('.swiper-slide').length;
      var prev = el.querySelector('.swiper-button-prev');
      var next = el.querySelector('.swiper-button-next');
      if (count < 2) {
        if (prev) prev.remove();
        if (next) next.remove();
        return;
      }
      var swiper = new Swiper(el, {
        slidesPerView: 1,
        spaceBetween: 0,
        loop: true,
        observer: true,
        observeParents: true,
        navigation: {
          nextEl: next,
          prevEl: prev
        }
      });
      el.querySelectorAll('img').forEach(function (img) {
        img.addEventListener('load', function () { swiper.update(); });
      });
    });
  })();
</script>
@endsection