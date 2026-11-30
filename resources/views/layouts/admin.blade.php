<x-layouts::app>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">{{__("Administration")}}</h1>
                <p class="text-secondary mb-0">{{__("Manage course, student,teacher and member access.")}}</p>
            </div>
       
        </div>


        <div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
            <div class="col">
                <div class="stat-card">
                    <div class="stat-label">{{__("Total Student")}}</div>
                    <div class="stat-number">{{ total_student() }}</div>
                </div>
            </div>
            <div class="col">
                <div class="stat-card">
                    <div class="stat-label">{{__("Total Teacher")}}</div>
                    <div class="stat-number">{{total_teacher()}}</div>
                </div>
            </div>
            <div class="col">
                <div class="stat-card">
                    <div class="stat-label">{{__("Total Course")}}</div>
                    <div class="stat-number">{{ total_course() }}</div>
                </div>
            </div>
            <div class="col">
                <div class="stat-card">
                    <div class="stat-label">{{__("Total Revenue")}}</div>
                    <div class="stat-number">{{ total_revenue()/100 }}$</div>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs mb-4" id="catalog">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-course*') ? 'active' : '' }}"
                    href="{{ route('admin-course') }}">
                    {{ __("Courses") }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-teacher*') ? 'active' : '' }}"
                    href="{{ route('admin-teacher') }}">{{ __("Teachers") }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-student*') ? 'active' : '' }}" href="{{ route('admin-student') }}">
                    {{ __("Students") }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-categories*') ? 'active' : '' }}" href="{{ route('admin-categories') }}">
                     {{ __("Categories") }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-order*') ? 'active' : '' }}" href="{{ route('admin-order') }}">
                     {{ __("Orders") }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-enrollment*') ? 'active' : '' }}" href="{{ route('admin-enrollment') }}">
                     {{ __("Enrollments") }}
                </a>
            </li>
        </ul>
        {{ $slot }}
    </div>
</x-layouts::app>
