# Integration Guide: Adding Leaderboard Links to Dashboard

## Overview

This guide shows how to integrate leaderboard links into your existing dashboard and navbar to make the leaderboard system easily accessible to users.

## Option 1: Add Navigation Links to Navbar

If you have a navbar in your `resources/views/layouts/app.blade.php`, add these links:

```blade
<!-- In the navigation menu section -->
<div class="nav-menu">
    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
    <a href="{{ route('lessons.index') }}" class="nav-link">Lessons</a>
    <a href="{{ route('quizzes.index') }}" class="nav-link">Quizzes</a>
    
    <!-- Add Leaderboard Dropdown -->
    <div class="nav-dropdown">
        <button class="nav-link dropdown-toggle">Leaderboard</button>
        <div class="dropdown-menu">
            <a href="{{ route('leaderboard.all-time') }}" class="dropdown-item">All-Time Rankings</a>
            <a href="{{ route('leaderboard.weekly') }}" class="dropdown-item">Weekly Rankings</a>
            <a href="{{ route('leaderboard.monthly') }}" class="dropdown-item">Monthly Rankings</a>
            <a href="{{ route('leaderboard.my-rank') }}" class="dropdown-item">My Rank</a>
        </div>
    </div>
    
    <a href="{{ route('scores.index') }}" class="nav-link">Scores</a>
</div>
```

## Option 2: Add Leaderboard Cards to Dashboard

Add a "Quick Access" section to your dashboard with leaderboard links:

```blade
<!-- resources/views/dashboard.blade.php -->

<div class="mt-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Rankings & Leaderboards</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- All-Time Rankings Card -->
        <a href="{{ route('leaderboard.all-time') }}" class="bg-blue-50 hover:bg-blue-100 rounded-lg p-4 transition">
            <div class="text-center">
                <div class="text-3xl mb-2">🏆</div>
                <h3 class="font-bold text-gray-800">All-Time Rankings</h3>
                <p class="text-sm text-gray-600 mt-2">View total performance</p>
            </div>
        </a>
        
        <!-- Weekly Rankings Card -->
        <a href="{{ route('leaderboard.weekly') }}" class="bg-green-50 hover:bg-green-100 rounded-lg p-4 transition">
            <div class="text-center">
                <div class="text-3xl mb-2">📈</div>
                <h3 class="font-bold text-gray-800">Weekly Rankings</h3>
                <p class="text-sm text-gray-600 mt-2">This week's top users</p>
            </div>
        </a>
        
        <!-- Monthly Rankings Card -->
        <a href="{{ route('leaderboard.monthly') }}" class="bg-orange-50 hover:bg-orange-100 rounded-lg p-4 transition">
            <div class="text-center">
                <div class="text-3xl mb-2">📅</div>
                <h3 class="font-bold text-gray-800">Monthly Rankings</h3>
                <p class="text-sm text-gray-600 mt-2">This month's standings</p>
            </div>
        </a>
        
        <!-- My Rank Card -->
        <a href="{{ route('leaderboard.my-rank') }}" class="bg-purple-50 hover:bg-purple-100 rounded-lg p-4 transition">
            <div class="text-center">
                <div class="text-3xl mb-2">👤</div>
                <h3 class="font-bold text-gray-800">My Rank</h3>
                <p class="text-sm text-gray-600 mt-2">Your position</p>
            </div>
        </a>
    </div>
</div>
```

## Option 3: Add Top 10 Widget to Dashboard

Show top 10 users directly on the dashboard:

```blade
<!-- resources/views/dashboard.blade.php -->

<div class="mt-8 bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Top 10 This Week</h2>
        <a href="{{ route('leaderboard.weekly') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
            View All →
        </a>
    </div>
    
    @php
        $weeklyTop = \App\Models\UserWeeklyRanking::with('user')
            ->orderBy('rank')
            ->limit(10)
            ->get();
    @endphp
    
    <div class="space-y-2">
        @forelse($weeklyTop as $ranking)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div class="flex items-center gap-3">
                    <!-- Medal -->
                    <div class="w-8 text-center font-bold text-lg">
                        @if($ranking->rank == 1) 🥇
                        @elseif($ranking->rank == 2) 🥈
                        @elseif($ranking->rank == 3) 🥉
                        @else {{ $ranking->rank }} @endif
                    </div>
                    
                    <!-- User Info -->
                    <div>
                        <p class="font-semibold text-gray-800">{{ $ranking->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $ranking->user->kelas }}</p>
                    </div>
                </div>
                
                <!-- Score -->
                <div class="text-right">
                    <p class="font-bold text-gray-800">{{ $ranking->total_score }}</p>
                    <p class="text-sm text-gray-600">points</p>
                </div>
            </div>
        @empty
            <p class="text-gray-600 text-center py-4">No ranking data yet</p>
        @endforelse
    </div>
</div>
```

## Option 4: Add User Rank Status to Dashboard Header

Show current user's rank prominently:

```blade
<!-- resources/views/dashboard.blade.php -->

<div class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
    <!-- Existing stat cards... -->
    
    <!-- User Rank Card -->
    @php
        $userRank = auth()->user()->allTimeRanking;
    @endphp
    
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 mb-2">Your Rank</p>
                <p class="text-4xl font-bold">
                    @if($userRank)
                        #{{ $userRank->rank }}
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="text-4xl">
                @if($userRank)
                    @if($userRank->rank == 1) 🥇
                    @elseif($userRank->rank == 2) 🥈
                    @elseif($userRank->rank == 3) 🥉
                    @else 🎯 @endif
                @else 📊 @endif
            </div>
        </div>
        <p class="text-purple-100 text-sm mt-4">
            <a href="{{ route('leaderboard.my-rank') }}" class="hover:text-white underline">
                View Details →
            </a>
        </p>
    </div>
</div>
```

## Option 5: Add Leaderboard Section to Mobile Menu

For mobile navigation:

```blade
<!-- In your mobile menu/sidebar -->
<div class="mobile-menu">
    <a href="{{ route('dashboard') }}" class="mobile-menu-item">Dashboard</a>
    <a href="{{ route('lessons.index') }}" class="mobile-menu-item">Lessons</a>
    <a href="{{ route('quizzes.index') }}" class="mobile-menu-item">Quizzes</a>
    
    <!-- Leaderboard Section -->
    <div class="mobile-menu-section">
        <p class="mobile-menu-label">Leaderboards</p>
        <a href="{{ route('leaderboard.all-time') }}" class="mobile-menu-item ml-4">
            🏆 All-Time
        </a>
        <a href="{{ route('leaderboard.weekly') }}" class="mobile-menu-item ml-4">
            📈 Weekly
        </a>
        <a href="{{ route('leaderboard.monthly') }}" class="mobile-menu-item ml-4">
            📅 Monthly
        </a>
        <a href="{{ route('leaderboard.my-rank') }}" class="mobile-menu-item ml-4">
            👤 My Rank
        </a>
    </div>
    
    <a href="{{ route('scores.index') }}" class="mobile-menu-item">Scores</a>
</div>
```

## Option 6: Add to User Profile Dropdown

In the user profile menu (top right of navbar):

```blade
<!-- In layouts/app.blade.php user menu -->
<div class="user-dropdown-menu">
    <a href="{{ route('profile.show') }}" class="dropdown-item">Profile</a>
    <a href="{{ route('leaderboard.my-rank') }}" class="dropdown-item">My Rankings</a>
    <hr />
    <a href="{{ route('settings.index') }}" class="dropdown-item">Settings</a>
    <a href="{{ route('logout') }}" class="dropdown-item">Logout</a>
</div>
```

## Example: Complete Dashboard with Leaderboard Integration

```blade
<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <!-- Header with User Rank -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Welcome, {{ auth()->user()->name }}!</h1>
        
        <!-- Rank Status Card -->
        @php
            $userRank = auth()->user()->allTimeRanking;
        @endphp
        @if($userRank)
        <div class="flex gap-4 mb-6">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-4 flex items-center gap-4">
                <div class="text-3xl">
                    @if($userRank->rank == 1) 🥇 @elseif($userRank->rank == 2) 🥈 @elseif($userRank->rank == 3) 🥉 @else 🎯 @endif
                </div>
                <div>
                    <p class="text-blue-100">Your Rank</p>
                    <p class="text-2xl font-bold">#{{ $userRank->rank }}</p>
                </div>
                <a href="{{ route('leaderboard.my-rank') }}" class="ml-auto btn btn-white">
                    View All Rankings
                </a>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Existing Dashboard Content -->
    <!-- ... your existing stat cards and charts ... -->
    
    <!-- Leaderboard Quick Access -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Rankings & Competition</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('leaderboard.all-time') }}" 
               class="bg-blue-50 hover:bg-blue-100 rounded-lg p-4 transition cursor-pointer">
                <div class="text-3xl mb-2">🏆</div>
                <h3 class="font-bold text-gray-800">All-Time</h3>
                <p class="text-sm text-gray-600">Total performance</p>
            </a>
            
            <a href="{{ route('leaderboard.weekly') }}" 
               class="bg-green-50 hover:bg-green-100 rounded-lg p-4 transition cursor-pointer">
                <div class="text-3xl mb-2">📈</div>
                <h3 class="font-bold text-gray-800">Weekly</h3>
                <p class="text-sm text-gray-600">This week's ranking</p>
            </a>
            
            <a href="{{ route('leaderboard.monthly') }}" 
               class="bg-orange-50 hover:bg-orange-100 rounded-lg p-4 transition cursor-pointer">
                <div class="text-3xl mb-2">📅</div>
                <h3 class="font-bold text-gray-800">Monthly</h3>
                <p class="text-sm text-gray-600">This month's ranking</p>
            </a>
            
            <a href="{{ route('leaderboard.my-rank') }}" 
               class="bg-purple-50 hover:bg-purple-100 rounded-lg p-4 transition cursor-pointer">
                <div class="text-3xl mb-2">👤</div>
                <h3 class="font-bold text-gray-800">My Rank</h3>
                <p class="text-sm text-gray-600">All your rankings</p>
            </a>
        </div>
    </div>
    
    <!-- Top 10 Widget -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Top 10 This Week</h3>
            <a href="{{ route('leaderboard.weekly') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                View All →
            </a>
        </div>
        
        @php
            $weeklyTop = \App\Models\UserWeeklyRanking::with('user')
                ->orderBy('rank')
                ->limit(10)
                ->get();
        @endphp
        
        <div class="space-y-2">
            @forelse($weeklyTop as $ranking)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 text-center font-bold text-lg">
                            @if($ranking->rank == 1) 🥇
                            @elseif($ranking->rank == 2) 🥈
                            @elseif($ranking->rank == 3) 🥉
                            @else {{ $ranking->rank }} @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $ranking->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $ranking->user->kelas }}</p>
                        </div>
                    </div>
                    <p class="font-bold text-gray-800">{{ $ranking->total_score }} pts</p>
                </div>
            @empty
                <p class="text-gray-600 text-center py-4">No ranking data yet</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
```

## CSS Styling for Leaderboard Links

Add this to your `resources/css/app.css`:

```css
/* Leaderboard Quick Access Cards */
.leaderboard-card {
    @apply bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition;
}

.leaderboard-card:hover {
    @apply transform scale-105;
}

/* Leaderboard Dropdown */
.nav-dropdown {
    @apply relative;
}

.dropdown-menu {
    @apply hidden absolute top-full left-0 bg-white shadow-lg rounded-lg min-w-48;
}

.nav-dropdown:hover .dropdown-menu {
    @apply block;
}

.dropdown-item {
    @apply block px-4 py-2 text-gray-800 hover:bg-gray-100 text-decoration-none;
}

.dropdown-item:first-child {
    @apply rounded-t-lg;
}

.dropdown-item:last-child {
    @apply rounded-b-lg;
}
```

## Testing the Integration

1. **Test Navigation Links**
   - Click each leaderboard link from navbar
   - Verify correct leaderboard page loads
   - Test back navigation

2. **Test Dashboard Cards**
   - Verify cards display correctly
   - Test hover effects
   - Test clicking cards navigates to leaderboards

3. **Test Rank Display**
   - Verify user rank displays on dashboard
   - Check medal emoji displays correctly
   - Test click-through to My Rank page

4. **Test Mobile**
   - View on smartphone/tablet
   - Verify mobile menu displays leaderboard links
   - Test touch interactions

5. **Test Data**
   - Complete a quiz
   - Run `php artisan ranking:update --all`
   - Verify dashboard rank updates

## Suggested Placement Priority

**Priority 1 (Essential):**
- Add leaderboard link to main navigation
- Add "My Rank" link near user profile

**Priority 2 (Recommended):**
- Add quick access cards on dashboard
- Add top 10 widget to dashboard

**Priority 3 (Nice to Have):**
- Add user rank status to dashboard header
- Add rank medals/badges throughout app
- Add leaderboard shortcut to mobile menu

## Code Examples by Framework/Template

### If Using Bootstrap
```blade
<div class="dropdown">
    <button class="btn btn-primary dropdown-toggle">
        Leaderboard
    </button>
    <div class="dropdown-menu">
        <a class="dropdown-item" href="{{ route('leaderboard.all-time') }}">All-Time</a>
        <a class="dropdown-item" href="{{ route('leaderboard.weekly') }}">Weekly</a>
        <a class="dropdown-item" href="{{ route('leaderboard.monthly') }}">Monthly</a>
        <a class="dropdown-item" href="{{ route('leaderboard.my-rank') }}">My Rank</a>
    </div>
</div>
```

### If Using Tailwind
```blade
<div class="group">
    <button class="px-4 py-2 text-gray-700 hover:text-gray-900">Leaderboard</button>
    <div class="hidden group-hover:block absolute bg-white shadow-lg rounded">
        <a href="{{ route('leaderboard.all-time') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">All-Time</a>
        <a href="{{ route('leaderboard.weekly') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Weekly</a>
        <a href="{{ route('leaderboard.monthly') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Monthly</a>
        <a href="{{ route('leaderboard.my-rank') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Rank</a>
    </div>
</div>
```

## Conclusion

Choose one or more options above based on your UI design and user experience goals. The leaderboard system is fully functional and ready to be integrated into your dashboard and navigation system.

For questions or support, refer to:
- `LEADERBOARD_QUICK_START.md` - Quick setup
- `LEADERBOARD_DOCUMENTATION.md` - Detailed technical docs
- View files in `resources/views/leaderboard/` for implementation examples
