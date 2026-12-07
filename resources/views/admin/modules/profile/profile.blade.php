@extends('admin.dashboard')
@section('admin_title', 'My profile — Admin')
@section('admin_page_title', 'My profile')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6"><div><h2 class="text-xl font-bold">My profile</h2><p class="text-sm text-muted">Manage your personal information and password.</p></div><div class="flex flex-wrap gap-2"></div></div>
<div class="grid xl:grid-cols-[20rem_1fr] gap-4 items-start">
 <div class="space-y-4"><div class="card"><div class="card-b text-center"><img id="bigAvatar" data-user-avatar class="w-28 h-28 rounded-full object-cover mx-auto border-4 border-line" alt=""><h2 class="font-bold text-lg mt-3" data-user-name></h2><p class="text-sm text-muted" data-user-title></p><p class="text-xs text-muted" data-user-email></p>
   <div id="avDz" class="dropzone mt-5 !p-3"><p class="text-sm font-semibold">Change photo</p><p class="text-xs text-muted">Recommended: 320 × 320 px square · JPG / PNG</p></div><button id="avRemove" type="button" class="btn btn-ghost btn-sm mt-3">Remove photo</button></div></div>
  <div class="card"><div class="card-h"><h2>Current session</h2></div><div class="card-b space-y-3 text-sm"><div class="flex justify-between gap-3"><span class="text-muted">Browser</span><b id="sessBrowser"></b></div><div class="flex justify-between gap-3"><span class="text-muted">Signed in</span><b id="sessTime"></b></div><div class="flex justify-between gap-3"><span class="text-muted">Type</span><b id="sessType" class="text-right"></b></div><div class="flex justify-between gap-3"><span class="text-muted">Member since</span><b id="statSince"></b></div><button data-logout class="btn btn-danger w-full mt-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10"/></svg> Log out</button></div></div></div>
 <div class="space-y-4">
  <div class="card"><div class="card-h"><h2>Personal information</h2></div><form id="profileForm" novalidate class="card-b grid sm:grid-cols-2 gap-4">
    <div><label class="label" for="name">Full name <span class=text-red-500>*</span> </label><input class="field" id="name" name="name"></div><div><label class="label" for="email">Email <span class=text-red-500>*</span> </label><input class="field" id="email" name="email" type="email"></div>
    <div><label class="label" for="phone">Phone </label><input class="field" id="phone" name="phone"></div><div><label class="label" for="title">Job title </label><input class="field" id="title" name="title"></div>
    <div class="sm:col-span-2"><label class="label" for="bio">Bio </label><textarea class="field" id="bio" name="bio" rows="4"></textarea></div><div class="sm:col-span-2"><div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></div></form></div>
  <div class="card"><div class="card-h"><h2>Change password</h2></div><form id="passForm" novalidate class="card-b grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2"><label class="label" for="current">Current password <span class=text-red-500>*</span> </label><input class="field" id="current" name="current" type="password" autocomplete="current-password"></div>
    <div><label class="label" for="newPass">New password <span class=text-red-500>*</span> </label><input class="field" id="newPass" name="newPass" type="password" autocomplete="new-password"><div id="strBar" class="strength mt-2"><span></span></div><p id="strLabel" class="hint"></p></div>
    <div><label class="label" for="confirm">Confirm new password <span class=text-red-500>*</span> </label><input class="field" id="confirm" name="confirm" type="password" autocomplete="new-password"></div>
    <div class="sm:col-span-2"><button class="btn btn-primary" type="submit">Update password</button></div></form></div>
 </div></div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/profile.js') }}"></script>
@endpush
