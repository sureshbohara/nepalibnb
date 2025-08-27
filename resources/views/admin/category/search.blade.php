<form method="get" action="{{ route('admin.category.index') }}" id="filterForm">
  <div class="card-header py-3">
      <div class="row align-items-center m-0">

          <div class="col-md-3 col-12 me-auto mb-md-0 mb-3">
              <select class="form-select" name="category_type" id="categoryType">
               <option value="listing" {{ request('category_type') == 'listing' ? 'selected' : '' }}>Listing</option>
               <option value="service" {{ request('category_type') == 'service' ? 'selected' : '' }}>Service</option>
               <option value="other" {{ request('category_type') == 'other' ? 'selected' : '' }}>Other</option>
               <option value="" {{ request('category_type') == '' ? 'selected' : '' }}>Show all</option>
           </select>
       </div>


       <div class="col-md-3 col-12 me-auto mb-md-0 mb-3">
          <select class="form-select" name="display_on" id="displayOn">
           <option value="all" {{ request('display_on') == 'all' ? 'selected' : '' }}>Default</option>
           <option value="home" {{ request('display_on') == 'home' ? 'selected' : '' }}>Home</option>
           <option value="menu" {{ request('display_on') == 'menu' ? 'selected' : '' }}>Menu</option>
           <option value="search_filter" {{ request('display_on') == 'search_filter' ? 'selected' : '' }}>Search Filter</option>
           <option value="" {{ request('display_on') == '' ? 'selected' : '' }}>Show all</option>
       </select>
   </div>


   <div class="col-md-3 col-6">
     <input type="search" name="name" id="searchInput" class="form-control" value="{{ request('name') }}" placeholder="Search...">
 </div>

 <div class="col-md-2 col-6">
     <select class="form-select" name="status" id="statusSelect">
         <option value="" {{ request('status') === '' ? 'selected' : '' }}>Show all</option>
         <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Publish</option>
         <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Draft</option>
         
     </select>
 </div>

 <div class="col-md-1 col-6">
  <a href="{{route('admin.category.index')}}" class="btn btn-custom">Reset</a>
</div>


</div>
</div>
</form>