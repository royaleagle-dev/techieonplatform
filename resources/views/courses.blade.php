@extends('layouts.app')

@section('content')
<style>
  .mode-option { border-color: #f3f4f6; background: rgba(249, 250, 251, 0.6); }
  .mode-option:hover:not(:disabled) { border-color: #d1d5db; }
  .mode-option.selected { border-color: #0B2E1F; background: rgba(11, 46, 31, 0.05); box-shadow: 0 0 0 1px #0B2E1F; }
  .mode-option:disabled { opacity: 0.5; cursor: not-allowed; }
</style>

  <section class="bg-brand-dark text-white relative overflow-hidden pt-16 md:pt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20">
      <div class="grid lg:grid-cols-2 gap-10 items-center">
        <!-- Left content -->
        <div>
          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight">
            Build the global career<br />you were made for
          </h1>
          <p class="mt-4 text-base sm:text-lg text-white/70 max-w-md">
            We gives you a path to keep growing as work changes around you.
          </p>
        </div>

        
        <div class="relative flex justify-center lg:justify-end gap-4 sm:gap-6">
          <img src="/assets/images/courses_hero.png" alt="" class="w-full max-w-[400px] sm:max-w-[480px] h-auto">
        </div>
      </div>
    </div>
  </section>

  
  <section class="bg-white border-b border-gray-100 sticky top-16 md:top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-5">
      <!-- One row on every screen size: search grows, filter button stays compact -->
      <div class="flex flex-row gap-2 sm:gap-4 items-center">
        <!-- Search -->
        <div class="relative flex-1 min-w-0 sm:max-w-xl">
          <svg class="pointer-events-none absolute left-3 sm:left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input
            id="course-search"
            type="search"
            placeholder="Search courses"
            aria-label="Search courses"
            class="w-full pl-10 sm:pl-11 pr-3 sm:pr-4 py-2.5 rounded-xl border border-gray-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-brand-dark/20 focus:border-brand-dark transition"
          />
        </div>

        <!-- Filter by -->
        <div class="relative flex-shrink-0">
          <button
            id="filter-btn"
            type="button"
            aria-haspopup="true"
            aria-expanded="false"
            aria-label="Filter by category"
            class="inline-flex items-center gap-2 px-3 sm:px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-medium text-gray-700 hover:bg-gray-50 transition whitespace-nowrap"
          >
            <svg class="w-5 h-5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            <span id="filter-label" class="hidden sm:inline max-w-[12rem] truncate">Filter by</span>
            <svg class="hidden sm:block w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
            <!-- Dot shows on mobile when a category filter is active -->
            <span id="filter-dot" class="hidden w-2 h-2 rounded-full bg-brand-lime ring-2 ring-brand-dark sm:!hidden"></span>
          </button>

          <!-- Filter dropdown: never wider than the screen, scrolls if tall -->
          <div id="filter-dropdown" class="filter-dropdown hidden absolute right-0 mt-2 w-64 max-w-[calc(100vw-2rem)] max-h-[60vh] overflow-y-auto bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
            <button type="button" class="filter-option w-full text-left px-4 py-3 sm:py-2 text-sm hover:bg-gray-50 font-medium text-brand-dark" data-category="all">All Categories</button>
            <button type="button" class="filter-option w-full text-left px-4 py-3 sm:py-2 text-sm hover:bg-gray-50 text-gray-700" data-category="technology">Technology & Development</button>
            <button type="button" class="filter-option w-full text-left px-4 py-3 sm:py-2 text-sm hover:bg-gray-50 text-gray-700" data-category="design">Design & Creative Media</button>
            <button type="button" class="filter-option w-full text-left px-4 py-3 sm:py-2 text-sm hover:bg-gray-50 text-gray-700" data-category="ai">Artificial Intelligence and Management</button>
            <button type="button" class="filter-option w-full text-left px-4 py-3 sm:py-2 text-sm hover:bg-gray-50 text-gray-700" data-category="data">Data and others</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  
  <main class="bg-gray-50/50 py-10 md:py-7">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
      <p id="no-results" class="hidden text-center text-sm text-gray-500 py-10">No courses match your search. Try another word or choose &quot;All Categories&quot;.</p>

      <!-- Technology & Development -->
      <section class="course-category" data-category="technology">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Technology & Development</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- Front End -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Front End Development" data-desc="Learn HTML, CSS, JavaScript, responsive design, and React to build attractive, interactive websites that work on mobile phones, tablets, and computers.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_1.png" alt="Front End Development" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Front End Development</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn HTML, CSS, JavaScript, responsive design, and React to build attractive, interactive websites that work on mobile phones, tablets, and computers.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Back End -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Back End Development" data-desc="Learn server-side programming, databases, APIs, authentication, and application logic using technologies such as Node.js, Python, and SQL.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_1.png" alt="Back End Development" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Back End Development</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn server-side programming, databases, APIs, authentication, and application logic using technologies such as Node.js, Python, and SQL.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Cybersecurity -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Cybersecurity" data-desc="Understand cyber threats, network security, ethical hacking fundamentals, vulnerability assessment, security monitoring, and incident response in authorised environments.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_1.png" alt="Cybersecurity" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Cybersecurity</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Understand cyber threats, network security, ethical hacking fundamentals, vulnerability assessment, security monitoring, and incident response in authorised environments.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Mobile App -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Mobile App Development" data-desc="Learn to create Android and iOS applications using Flutter, React Native, or native development technologies.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_1.png" alt="Mobile App Development" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Mobile App Development</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn to create Android and iOS applications using Flutter, React Native, or native development technologies.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>
        </div>
      </section>

      <!-- Design & Creative Media -->
      <section class="course-category" data-category="design">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Design & Creative Media</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- Video Editing -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Video Editing & Motion Graphics" data-desc="Learn video cutting, transitions, audio editing, colour correction, subtitles, storytelling, animation, and promotional video production using Premiere Pro, CapCut, or After Effects.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_2.png" alt="Video Editing" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Video Editing & Motion Graphics</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn video cutting, transitions, audio editing, colour correction, subtitles, storytelling, animation, and promotional video production using Premiere Pro, CapCut, or After Effects.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- UI/UX -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="UI/UX Design & Product Design" data-desc="Learn user research, user journeys, wireframing, prototyping, usability testing and interface design with Figma. Develop digital products based on user needs.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_3.png" alt="UI/UX Design" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">UI/UX Design & Product Design</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn user research, user journeys, wireframing, prototyping, usability testing and interface design with Figma. Develop digital products based on user needs.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Social Media Marketing -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Social Media Marketing" data-desc="Cinematography is a valuable skill in the digital age, offering opportunities for storytelling, creativity, and career prospects in various digital platforms and industries.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_5.png" alt="Social Media Marketing" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Social Media Marketing</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Cinematography is a valuable skill in the digital age, offering opportunities for storytelling, creativity, and career prospects in various digital platforms and industries.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>
        </div>
      </section>

      <!-- Artificial Intelligence and Management -->
      <section class="course-category" data-category="ai">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Artificial Intelligence and Management</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- AI Agents -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="AI Agents & Chatbot" data-desc="Build AI-powered chatbots and assistants for customer support, automation, sales, and business operations. Learn prompting, knowledge bases, tool integration, and workflow design.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_2.png" alt="AI Agents" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">AI Agents & Chatbot</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Build AI-powered chatbots and assistants for customer support, automation, sales, and business operations. Learn prompting, knowledge bases, tool integration, and workflow design.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Product Management -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Product Management" data-desc="Learn product discovery, customer research, product roadmaps, requirements, prioritisation, metrics, and collaboration with design and engineering teams.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_4.png" alt="Product Management" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Product Management</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Learn product discovery, customer research, product roadmaps, requirements, prioritisation, metrics, and collaboration with design and engineering teams.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

        </div>
      </section>

      <!-- Data and others -->
      <section class="course-category" data-category="data">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Data and others</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- Virtual Assistance -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Virtual Assistance" data-desc="Develop skills in email and calendar management, online research, data entry, document preparation, customer communication and remote-work tools.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_4.png" alt="Virtual Assistance" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Virtual Assistance</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Develop skills in email and calendar management, online research, data entry, document preparation, customer communication and remote-work tools.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>

          <!-- Robotics -->
          <article class="course-card bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition" data-title="Robotics" data-desc="Cinematography is a valuable skill in the digital age, offering opportunities for storytelling, creativity, and career prospects in various digital platforms and industries.">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="assets/images/courses/image_5.png" alt="Robotics" class="w-full h-full object-cover" />
            </div>
            <div class="p-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-emerald-600">Available Course</span>
                <span class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm leading-snug">Robotics</h3>
              <p class="mt-1.5 text-xs text-gray-500 leading-relaxed line-clamp-3">
                Cinematography is a valuable skill in the digital age, offering opportunities for storytelling, creativity, and career prospects in various digital platforms and industries.
              </p>
              <button type="button" class="course-enroll mt-4 inline-flex w-full justify-center items-center text-sm font-semibold text-brand-dark border border-gray-200 rounded-full py-2 hover:bg-gray-50 transition">
                Enroll Now
              </button>
            </div>
          </article>
        </div>
      </section>

    </div>
  </main>

  
  <section class="bg-white py-14 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
        <div>
          <img
              src="assets/images/women_in_tech.png"
              alt="Woman in Tech"
              class="md:w-[400px]"
        />
        </div>
        <div class="flex-1 bg-[#E8F0FE] rounded-2xl p-8 md:p-10">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Woman in Tech</h2>
          <p class="mt-4 text-gray-700 leading-relaxed max-w-xl">
            At <strong>TOP</strong> trained women have already demonstrated significant economic and social contributions in their workplaces. Through <strong>TOP WiT</strong> and your backing, we can empower additional women to initiate and thrive in their tech careers.
          </p>
          <a href="{{ route('apply') }}" class="mt-6 inline-flex items-center bg-brand-dark text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-brand-green transition text-sm">
            Apply For Scholarship
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== COURSE PRICE MODAL ========== -->
  <div id="course-modal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-brand-darker/60 backdrop-blur-sm" data-modal-close></div>

    <!-- Bottom sheet on mobile, centered dialog on larger screens -->
    <div class="relative flex min-h-full items-end sm:items-center justify-center p-0 sm:p-6">
      <div data-modal-panel tabindex="-1" class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-2xl shadow-2xl p-6 sm:p-7 outline-none">
        <div class="flex items-start justify-between gap-4">
          <div class="min-w-0">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Available Course</p>
            <h3 id="modal-title" class="mt-1 text-lg font-extrabold text-gray-900 leading-snug"></h3>
          </div>
          <button type="button" data-modal-close aria-label="Close" class="-mt-1 -mr-1 w-9 h-9 flex-shrink-0 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <p id="modal-desc" class="mt-2 text-sm text-gray-500 leading-relaxed line-clamp-3"></p>

        <p class="mt-5 text-xs font-semibold tracking-wider text-gray-400 uppercase">Choose your mode</p>
        <div class="mt-2 grid grid-cols-2 gap-3">
          <button type="button" data-mode-option="physical" aria-pressed="false"
            class="mode-option text-left rounded-2xl border p-4 transition">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Physical</p>
            <p id="modal-physical" class="mt-1 text-base sm:text-lg font-extrabold text-brand-dark">&mdash;</p>
          </button>
          <button type="button" data-mode-option="online" aria-pressed="false"
            class="mode-option text-left rounded-2xl border p-4 transition">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Online</p>
            <p id="modal-online" class="mt-1 text-base sm:text-lg font-extrabold text-brand-dark">&mdash;</p>
          </button>
        </div>

        <a id="modal-enroll" href="#"
          class="mt-5 w-full inline-flex justify-center items-center bg-brand-lime text-brand-dark text-sm font-semibold py-3 rounded-xl hover:bg-brand-yellow transition opacity-50 pointer-events-none">
          Enroll &amp; Pay
        </a>
        <a href="{{ route('apply') }}"
          class="mt-2 w-full inline-flex justify-center items-center border border-gray-200 text-brand-dark text-sm font-semibold py-3 rounded-xl hover:bg-gray-50 transition">
          Apply for Scholarship
        </a>
      </div>
    </div>
  </div>
@endsection

@section('javascript')
<script>
  window.COURSE_PRICES = @json(
    $coursePrices->map(fn ($price) => [
      'physical' => $price->physical_price !== null ? (float) $price->physical_price : null,
      'online' => $price->online_price !== null ? (float) $price->online_price : null,
    ])
  );
</script>
<script>
  (function () {
    const searchInput = document.getElementById('course-search');
    const filterBtn = document.getElementById('filter-btn');
    const dropdown = document.getElementById('filter-dropdown');
    const options = document.querySelectorAll('.filter-option');
    const categories = document.querySelectorAll('.course-category');
    const filterLabel = document.getElementById('filter-label');
    const filterDot = document.getElementById('filter-dot');
    const noResults = document.getElementById('no-results');
    let activeCategory = 'all';

    function applyFilters() {
      const query = (searchInput?.value || '').trim().toLowerCase();
      let totalVisible = 0;
      categories.forEach(section => {
        const inCategory = activeCategory === 'all' || section.dataset.category === activeCategory;
        let visibleCards = 0;
        section.querySelectorAll('.course-card').forEach(card => {
          const text = ((card.dataset.title || '') + ' ' + (card.dataset.desc || '')).toLowerCase();
          const show = inCategory && (!query || text.includes(query));
          card.style.display = show ? '' : 'none';
          if (show) visibleCards++;
        });
        section.style.display = visibleCards > 0 ? '' : 'none';
        totalVisible += visibleCards;
      });
      noResults?.classList.toggle('hidden', totalVisible > 0);
    }

    function setDropdown(open) {
      dropdown.classList.toggle('hidden', !open);
      filterBtn.setAttribute('aria-expanded', String(open));
    }

    filterBtn?.addEventListener('click', (e) => {
      e.stopPropagation();
      setDropdown(dropdown.classList.contains('hidden'));
    });

    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) setDropdown(false);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setDropdown(false);
    });

    options.forEach(opt => {
      opt.setAttribute('type', 'button');
      opt.addEventListener('click', () => {
        activeCategory = opt.dataset.category;
        options.forEach(o => {
          const active = o === opt;
          o.classList.toggle('font-medium', active);
          o.classList.toggle('text-brand-dark', active);
          o.classList.toggle('text-gray-700', !active);
          o.setAttribute('aria-pressed', String(active));
        });
        // Show the chosen category on the button (desktop) or a dot (mobile)
        const isAll = activeCategory === 'all';
        if (filterLabel) filterLabel.textContent = isAll ? 'Filter by' : opt.textContent.trim();
        filterDot?.classList.toggle('hidden', isAll);
        setDropdown(false);
        applyFilters();
      });
    });

    searchInput?.addEventListener('input', applyFilters);
  })();
</script>

<script>
  (function () {
    const modal = document.getElementById('course-modal');
    if (!modal) return;

    const titleEl = document.getElementById('modal-title');
    const descEl = document.getElementById('modal-desc');
    const physicalEl = document.getElementById('modal-physical');
    const onlineEl = document.getElementById('modal-online');
    const panel = modal.querySelector('[data-modal-panel]');
    const enrollLink = document.getElementById('modal-enroll');
    const modeButtons = modal.querySelectorAll('[data-mode-option]');
    const registerUrl = @json(route('courses.register'));

    const ngn = new Intl.NumberFormat('en-NG', {
      style: 'currency',
      currency: 'NGN',
      maximumFractionDigits: 0,
    });

    let lastFocused = null;
    let currentName = '';
    let selectedMode = '';

    function priceLabel(value) {
      return (value === null || value === undefined || value === '')
        ? 'Contact us'
        : ngn.format(value);
    }

    function hasPrice(value) {
      return value !== null && value !== undefined && value !== '';
    }

    function updateEnrollLink() {
      if (!enrollLink) return;
      if (!selectedMode) {
        enrollLink.setAttribute('href', '#');
        enrollLink.classList.add('opacity-50', 'pointer-events-none');
        return;
      }
      enrollLink.setAttribute(
        'href',
        registerUrl + '?course=' + encodeURIComponent(currentName) + '&mode=' + encodeURIComponent(selectedMode)
      );
      enrollLink.classList.remove('opacity-50', 'pointer-events-none');
    }

    function setMode(mode) {
      selectedMode = mode;
      modeButtons.forEach(btn => {
        const active = btn.dataset.modeOption === mode;
        btn.classList.toggle('selected', active);
        btn.setAttribute('aria-pressed', String(active));
      });
      updateEnrollLink();
    }

    function openModal(card) {
      currentName = card.dataset.title || '';
      const prices = (window.COURSE_PRICES || {})[currentName] || {};
      titleEl.textContent = currentName;
      descEl.textContent = card.dataset.desc || '';
      physicalEl.textContent = priceLabel(prices.physical);
      onlineEl.textContent = priceLabel(prices.online);

      // Only modes with an admin-set price can be selected
      modeButtons.forEach(btn => {
        btn.disabled = !hasPrice(prices[btn.dataset.modeOption]);
      });

      // Default to the first available mode
      if (hasPrice(prices.physical)) {
        setMode('physical');
      } else if (hasPrice(prices.online)) {
        setMode('online');
      } else {
        setMode('');
      }

      lastFocused = document.activeElement;
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      panel?.focus();
    }

    function closeModal() {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
      if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    }

    modeButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        if (btn.disabled) return;
        setMode(btn.dataset.modeOption);
      });
    });

    document.querySelectorAll('.course-card').forEach(card => {
      card.style.cursor = 'pointer';
      card.setAttribute('tabindex', '0');
      card.setAttribute('role', 'button');
      card.addEventListener('click', () => openModal(card));
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openModal(card);
        }
      });
    });

    modal.querySelectorAll('[data-modal-close]').forEach(el => {
      el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
  })();
</script>
@endsection
