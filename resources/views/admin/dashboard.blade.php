@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
  <main class="page-content">
      <x-breadcrumb :title="'Dashboard'" :subTitle="'Admin Dashboard'" :breadcrumbItems="['Home', 'Main']" />
          @include('partials.admin.top_section') 
          @include('partials.admin.top_host')<br>
          @include('partials.admin.analytics')
          @include('partials.admin.top_listing')
          
  </main>
@endsection


