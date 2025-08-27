<div class="card shadow-sm border-0 p-4">
                            <h4 class="mb-4">
                                <i class="fas fa-user me-2 text-primary" aria-hidden="true"></i> Edit Profile
                            </h4>
                            <form method="POST" id="profileUpdate" enctype="multipart/form-data" novalidate>@csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-semibold">Full Name</label>
                                        <input 
                                            id="name" name="name" type="text" 
                                            class="form-control @error('name') is-invalid @enderror" 
                                            value="{{ old('name', Auth::user()->name) }}" 
                                            required aria-required="true" 
                                            placeholder="Enter your full name"
                                        >
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">Email Address</label>
                                        <input 
                                            id="email" name="email" type="email" 
                                            class="form-control @error('email') is-invalid @enderror" 
                                            value="{{ old('email', Auth::user()->email) }}" 
                                            required aria-required="true" 
                                            placeholder="Enter your email"
                                        >
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone_number" class="form-label fw-semibold">Phone Number</label>
                                        <input 
                                            id="phone_number" name="phone_number" type="tel" 
                                            class="form-control @error('phone_number') is-invalid @enderror" 
                                            value="{{ old('phone_number', Auth::user()->phone_number) }}" 
                                            placeholder="+977-XXXXXXXXXX"
                                        >
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="address" class="form-label fw-semibold">Address</label>
                                        <input 
                                            id="address" name="address" type="text" 
                                            class="form-control @error('address') is-invalid @enderror" 
                                            value="{{ old('address', Auth::user()->address) }}" 
                                            placeholder="Street address, P.O. box, company name, c/o"
                                        >
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="city" class="form-label fw-semibold">City</label>
                                        <input 
                                            id="city" name="city" type="text" 
                                            class="form-control @error('city') is-invalid @enderror" 
                                            value="{{ old('city', Auth::user()->city) }}" 
                                            placeholder="City"
                                        >
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="state" class="form-label fw-semibold">State</label>
                                        <input 
                                            id="state" name="state" type="text" 
                                            class="form-control @error('state') is-invalid @enderror" 
                                            value="{{ old('state', Auth::user()->state) }}" 
                                            placeholder="State / Province"
                                        >
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="country" class="form-label fw-semibold">Country</label>
                                        <input 
                                            id="country" name="country" type="text" 
                                            class="form-control @error('country') is-invalid @enderror" 
                                            value="{{ old('country', Auth::user()->country) }}" 
                                            placeholder="Country"
                                        >
                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="bio" class="form-label fw-semibold">Bio</label>
                                        <textarea 
                                            id="bio" name="bio" class="form-control @error('bio') is-invalid @enderror" rows="4" 
                                            placeholder="Tell us a little about yourself...">{{ old('bio', Auth::user()->bio) }}</textarea>
                                        @error('bio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="image" class="form-label fw-semibold">Profile Picture</label>
                                        <input 
                                            id="image" name="image" type="file" class="form-control @error('image') is-invalid @enderror" 
                                            accept="image/*" aria-describedby="imageHelp"
                                        >
                                        <div id="imageHelp" class="form-text">Supported formats: JPG, PNG, GIF. Max size: 2MB.</div>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn app-btn d-flex align-items-center">
                                            <i class="fa fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>