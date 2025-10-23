@extends('layouts.app')

@section('title', 'Profile - Sistem Manajemen Sampah')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card card-custom mb-4">
                <div class="card-body text-center py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px 10px 0 0;">
                    <div class="mb-3">
                        <i class="bi bi-person-circle" style="font-size: 6rem;"></i>
                    </div>
                    <h2>{{ $username }}</h2>
                    <p class="mb-0">Administrator Sistem</p>
                </div>
            </div>

            <div class="card card-custom mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Profile</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-person"></i> Username:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $username }}
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-shield-check"></i> Role:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-success">Administrator</span>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-envelope"></i> Email:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ strtolower($username) }}@sampah.com
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-telephone"></i> No. HP:</strong>
                        </div>
                        <div class="col-md-8">
                            +62 812-3456-7890
                        </div>
                    </div>
                    <hr>
