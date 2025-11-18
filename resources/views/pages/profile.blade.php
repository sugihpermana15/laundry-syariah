@extends('layouts.vertical', ['title' => 'Profile'])

@section('css')
    @vite(['node_modules/tobii/dist/css/tobii.min.css'])
@endsection

@section('content')

    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                <h4 class="page-title">Profile</h4>
                <div class="">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Approx</a>
                        </li><!--end nav-item-->
                        <li class="breadcrumb-item"><a href="#">Pages</a>
                        </li><!--end nav-item-->
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4  rounded text-center img-bg">

                </div><!--end card-body-->
                <div class="position-relative">
                    <div class="shape overflow-hidden text-card-bg">
                        <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-body mt-n6">
                    <div class="row align-items-center">
                        <div class="col ">
                            <div class="d-flex align-items-center">
                                <div class="position-relative">
                                    <img src="/images/users/avatar-5.jpg" alt="" class="rounded-circle img-fluid">
                                    <div class="position-absolute top-50 start-100 translate-middle">
                                        <img src="/images/flags/baha_flag.jpg" alt=""
                                            class="rounded-circle thumb-sm border border-3 border-white">
                                    </div>
                                </div>
                                <div class="flex-grow-1 text-truncate ms-3 align-self-end">
                                    <h5 class="m-0 fs-3 fw-bold">Karen Savage</h5>
                                    <p class="text-muted mb-0">@karen</p>
                                </div><!--end media body-->
                            </div><!--end media-->
                        </div><!--end col-->
                    </div><!--end row-->
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <div class="mt-3">
                                <div class="text-body mb-2  d-flex align-items-center"><i
                                        class="iconoir-language fs-20 me-1 text-muted"></i><span
                                        class="text-body fw-semibold">Language :</span> English / French / Spanish</div>
                                <div class="text-muted mb-2 d-flex align-items-center"><i
                                        class="iconoir-mail-out fs-20 me-1"></i><span class="text-body fw-semibold">Email
                                        :</span><a href="#"
                                        class="text-primary text-decoration-underline">example@example.com</a></div>
                                <div class="text-body mb-3 d-flex align-items-center"><i
                                        class="iconoir-phone fs-20 me-1 text-muted"></i><span
                                        class="text-body fw-semibold">Phone :</span> +1 123 456 789</div>
                                <button type="button" class="btn btn-primary  d-inline-block">Follow</button>
                                <button type="button" class="btn btn-light  d-inline-block">Hire Me</button>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->

                </div><!--end card-body-->
            </div><!--end card-->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Personal Information</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="#" class="float-end text-muted d-inline-flex text-decoration-underline"><i
                                    class="iconoir-edit-pencil fs-18 me-1"></i>Edit</a>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body pt-0">
                    <p class="text-muted fw-medium mb-3">It is a long established fact that a reader will be distracted by
                        the readable content of a page when looking at its layout.</p>
                    <div class="mb-3">
                        <span
                            class="badge bg-transparent border border-light text-gray-700 fs-12 fw-medium mb-1">Javascript</span>
                        <span
                            class="badge bg-transparent border border-light text-gray-700 fs-12 fw-medium mb-1">Python</span>
                        <span
                            class="badge bg-transparent border border-light text-gray-700 fs-12 fw-medium mb-1">Angular</span>
                        <span
                            class="badge bg-transparent border border-light text-gray-700 fs-12 fw-medium mb-1">Reactjs</span>
                        <span
                            class="badge bg-transparent border border-light text-gray-700 fs-12 fw-medium mb-1">Flutter</span>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class=""><i class="las la-birthday-cake me-2 text-secondary fs-22 align-middle"></i> <b> Birth
                                Date </b> : 06 June 1989</li>
                        <li class="mt-2"><i class="las la-briefcase me-2 text-secondary fs-22 align-middle"></i> <b>
                                Position </b> : Full Stack Developer</li>
                        <li class="mt-2"><i class="las la-university me-2 text-secondary fs-22 align-middle"></i> <b>
                                Education </b> : Stanford Univercity</li>
                        <li class="mt-2"><i class="las la-language me-2 text-secondary fs-22 align-middle"></i> <b>
                                Languages </b> : English, French, Spanish</li>
                        <li class="mt-2"><i class="las la-phone me-2 text-secondary fs-22 align-middle"></i> <b> Phone </b>
                            : +91 23456 78910</li>
                        <li class="mt-2"><i class="las la-envelope text-secondary fs-22 align-middle me-2"></i> <b> Email
                            </b> : mannat.theme@gmail.com</li>
                    </ul>
                    <div class="row justify-content-center mt-4">
                        <div class="col-auto text-end border-end">
                            <span
                                class="thumb-md justify-content-center d-flex align-items-center bg-blue text-white rounded-circle ms-auto mb-1">
                                <i class="fab fa-facebook-f"></i>
                            </span>
                            <p class="mb-0 fw-semibold">Facebook</p>
                            <h4 class="m-0 fw-bold">25k <span class="text-muted fs-12 fw-normal">Followers</span></h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <span
                                class="thumb-md justify-content-center d-flex align-items-center bg-black text-white rounded-circle mb-1">
                                <i class="fab fa-x-twitter"></i>
                            </span>
                            <p class="mb-0 fw-semibold">Twitter</p>
                            <h4 class="m-0 fw-bold">58k <span class="text-muted fs-12 fw-normal">Followers</span></h4>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div> <!--end col-->
        <div class="col-md-8">
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link fw-medium active" data-bs-toggle="tab" href="#settings" role="tab"
                        aria-selected="false">Settings</a>
                </li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
                <div class="tab-pane active" id="settings" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h4 class="card-title">Personal Information</h4>
                                </div><!--end col-->
                            </div> <!--end row-->
                        </div><!--end card-header-->
                        <div class="card-body pt-0">
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">First
                                    Name</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="text" value="Rosa">
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Last
                                    Name</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="text" value="Dodson">
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Company
                                    Name</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="text" value="MannatThemes">
                                    <span class="form-text text-muted font-12">We'll never share your email with anyone
                                        else.</span>
                                </div>
                            </div>

                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Contact
                                    Phone</label>
                                <div class="col-lg-9 col-xl-8">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="las la-phone"></i></span>
                                        <input type="text" class="form-control" value="+123456789" placeholder="Phone"
                                            aria-describedby="basic-addon1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Email
                                    Address</label>
                                <div class="col-lg-9 col-xl-8">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="las la-at"></i></span>
                                        <input type="text" class="form-control" value="rosa.dodson@demo.com"
                                            placeholder="Email" aria-describedby="basic-addon1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Website
                                    Link</label>
                                <div class="col-lg-9 col-xl-8">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="la la-globe"></i></span>
                                        <input type="text" class="form-control" value=" https://mannatthemes.com/"
                                            placeholder="Email" aria-describedby="basic-addon1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">USA</label>
                                <div class="col-lg-9 col-xl-8">
                                    <select class="form-select">
                                        <option>London</option>
                                        <option>India</option>
                                        <option>USA</option>
                                        <option>Canada</option>
                                        <option>Thailand</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-9 col-xl-8 offset-lg-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                </div>
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Change Password</h4>
                        </div><!--end card-header-->
                        <div class="card-body pt-0">
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Current
                                    Password</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="password" placeholder="Password">
                                    <a href="#" class="text-primary font-12">Forgot password ?</a>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">New
                                    Password</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="password" placeholder="New Password">
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Confirm
                                    Password</label>
                                <div class="col-lg-9 col-xl-8">
                                    <input class="form-control" type="password" placeholder="Re-Password">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-9 col-xl-8 offset-lg-3">
                                    <button type="submit" class="btn btn-primary">Change Password</button>
                                    <button type="button" class="btn btn-danger">Cancel</button>
                                </div>
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div>
            </div>
        </div> <!--end col-->
    </div><!--end row-->

@endsection

@section('script-bottom')
    @vite(['resources/js/pages/profile.init.js'])
@endsection