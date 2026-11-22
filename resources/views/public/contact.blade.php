@extends('layouts.public')
@section('title', 'Contact Us - CiviTrack')

@section('content')
<div class="page-banner">
    <div class="container text-center">
        <h2><i class="bi bi-chat-square-text me-2"></i>Contact Us</h2>
        <p>Get in touch with your barangay office</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h4 class="fw-800 mb-4" style="color: #0f172a;">Get in Touch</h4>

                    <div class="d-flex flex-column gap-4">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h6>Address</h6>
                                <p>Upper General Luna Barangay Hall<br>Upper General Luna Road<br>Baguio City, Benguet 2600</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <h6>Phone</h6>
                                <a href="tel:+63744457247">(074) 445-7247</a>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-globe2"></i>
                            </div>
                            <div>
                                <h6>Online</h6>
                                <p class="mb-1">Request certificates and file blotters through the resident portal.</p>
                                <a href="{{ route('public.services') }}">Access Barangay Services</a>
                            </div>
                        </div>

                    </div>

                    <div class="office-hours mt-4">
                        <h6 class="fw-700 mb-3"><i class="bi bi-clock me-2"></i>Office Hours</h6>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Monday - Friday</span>
                            <span class="fw-600 text-primary">8:00 AM - 5:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Saturday - Sunday</span>
                            <span class="fw-600">Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100 p-2">
                <iframe
                    class="map-frame"
                    title="Map showing Barangay General Luna, Baguio City"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=16.4128365%2C120.6015305&amp;t=&amp;z=16&amp;ie=UTF8&amp;iwloc=&amp;output=embed">
                </iframe>
            </div>
        </div>
    </div>
</div>
@endsection
