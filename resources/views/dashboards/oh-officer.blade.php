<x-app-layout>
    

    <style>
        .custom-sidebar {
            width: 280px;
            background-color: white;
            color: black;
            position: fixed;
            height: calc(100vh - 64px);
            top: 64px;
            left: 0;
            overflow-y: auto;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.08);
            z-index: 40;
            border-right: 1px solid #e8ecf1;
        }

        .sidebar-header {
            padding: 24px 25px 20px;
            border-bottom: 1px solid #e8ecf1;
            text-align: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #0d7a3d 0%, #1bb74d 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 20px;
        }

        .sidebar-header h2 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: #1e3a5f;
        }

        .sidebar-header p {
            font-size: 11px;
            color: #718096;
            margin: 2px 0 0;
        }

        .nav-menu {
            list-style: none;
            padding: 16px 0;
            margin: 0;
        }

        .nav-item {
            margin: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 25px;
            color: black;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: #f5f7fa;
            border-left-color: #1bb74d;
        }

        .nav-link.active {
            background: #f5f7fa;
            border-left-color: #1bb74d;
            font-weight: 600;
        }

        /* UNIFORM GAP – 4px for ALL links (was 12px) */
        .nav-link .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            margin-right: 4px;
            flex-shrink: 0;
        }

        .nav-link .nav-icon svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nav-link .badge {
            background: #e8ecf1;
            color: #1e3a5f;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .nav-link .badge-red {
            background: #fef5f5;
            color: #c2185b;
        }

        .nav-link .badge-yellow {
            background: #fef3c7;
            color: #d97706;
        }

        .nav-link .badge-blue {
            background: #e3f2fd;
            color: #1976d2;
        }

        .nav-link .badge-orange {
            background: #fff3e0;
            color: #f57c00;
        }

        .nav-link .badge-purple {
            background: #f0f4ff;
            color: #4f46e5;
        }

        .nav-link .badge-green {
            background: #e8f5e9;
            color: #0d7a3d;
        }

        .nav-section-title {
            padding: 16px 25px 8px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            font-weight: 700;
            margin-top: 4px;
        }

        /* ======================================================== */
        /* MAIN CONTENT                                             */
        /* ======================================================== */
        .main-content-with-sidebar {
            margin-left: 280px;
            padding: 20px 30px 35px;
            background: #f8fafc;
            min-height: calc(100vh - 64px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px 18px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e8ecf1;
            transition: all 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #0d7a3d;
            line-height: 1;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #718096;
            margin-top: 6px;
        }

        /* Activity Cards (for analytics & health) */
        .activity-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e8ecf1;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 22px;
            background: linear-gradient(180deg, #0d7a3d, #1bb74d);
            border-radius: 2px;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .metric-item {
            padding: 16px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e8ecf1;
        }

        .metric-item-label {
            font-size: 12px;
            color: #7f8c8d;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .metric-item-value {
            font-size: 24px;
            font-weight: 800;
            color: #1e3a5f;
        }

        .quick-action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: 12px;
        }

        .quick-action-btn {
            background: white;
            border: 2px solid #e8ecf1;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.2s;
            text-decoration: none;
            color: #1e3a5f;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .quick-action-btn:hover {
            border-color: #0d7a3d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13,122,61,0.1);
        }

        .quick-action-icon {
            width: 48px;
            height: 48px;
            background: #0d7a3d;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .custom-sidebar {
                width: 80px;
            }
            .main-content-with-sidebar {
                margin-left: 80px;
                padding: 16px;
            }
            .sidebar-header h2,
            .sidebar-header p,
            .nav-link .nav-text,
            .nav-section-title {
                display: none;
            }
            .nav-link {
                justify-content: center;
                padding: 14px 0;
            }
            .nav-link .nav-icon {
                margin-right: 0;
            }
            .nav-link .badge {
                display: none;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* scrollbar */
        .custom-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-sidebar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }
    </style>

    <!-- ======================================================== -->
    <!-- SIDEBAR – OH Officer specific navigation                  -->
    <!-- ======================================================== -->
    <aside class="custom-sidebar">
        <nav>
            <ul class="nav-menu">            
                <!-- Exposure Management -->
                <div class="nav-section-title">Exposure Management</div>
                <li class="nav-item">
                    <a href="{{ route('oh.exposures.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        </span>
                        <span class="nav-text">View All Exposures</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('exposures.create') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                        </span>
                        <span class="nav-text">Report New Exposure</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('oh.tb-exposures.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </span>
                        <span class="nav-text">TB Exposure Management</span>
                    </a>
                </li>

                <!-- Medical Services -->
                <div class="nav-section-title">Medical Services</div>
                <li class="nav-item">
                    <a href="{{ route('oh.records.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                            </svg>
                        </span>
                        <span class="nav-text">Medical Surveillance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('oh.vaccinations.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </span>
                        <span class="nav-text">Vaccination Records</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('oh.certificates.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M14.828 14.828a4 4 0 0 1-5.656 0M9 10h1M15 10h1M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </span>
                        <span class="nav-text">Fitness Certificates</span>
                    </a>
                </li>

                <!-- Wellness Programs -->
                <div class="nav-section-title">Wellness Programs</div>
                <li class="nav-item">
                    <a href="{{ route('oh.wellness.assessments.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        </span>
                        <span class="nav-text">Wellness Assessments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('oh.wellness.counseling.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </span>
                        <span class="nav-text">Counseling Sessions</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('oh.wellness.programs.index') }}" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <span class="nav-text">Wellness Programs</span>
                    </a>
                </li>

                <!-- Quick Stats -->
                <div class="nav-section-title">Quick Stats</div>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </span>
                        <span>Pending Review</span>
                        <span class="badge badge-yellow">{{ $pendingExposures }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        </span>
                        <span>PEP Ongoing</span>
                        <span class="badge badge-green">{{ $pepOngoing }}</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT – OH Officer Dashboard                      -->
    <!-- ======================================================== -->
    <div class="main-content-with-sidebar">
        <div style="margin-bottom: 24px; border-bottom: 2px solid #e8ecf1; padding-bottom: 16px;">
            <p style="color: #718096; font-size: 14px; margin: 0; font-weight: 500;">EXPOSURE MANAGEMENT & MEDICAL SURVEILLANCE</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $pendingExposures }}</div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $allExposures }}</div>
                <div class="stat-label">Total Exposures</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $pepOngoing }}</div>
                <div class="stat-label">PEP Ongoing</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">0</div>
                <div class="stat-label">Critical Cases</div>
            </div>
        </div>
    </div>
</x-app-layout>