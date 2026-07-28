@props(['role', 'items' => []])

<style>
    .custom-sidebar {
        width: 280px;
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5aa0 100%);
        color: white;
        position: fixed;
        height: calc(100vh - 64px);
        top: 64px;
        left: 0;
        overflow-y: auto;
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.08);
        z-index: 40;
    }

    .sidebar-header {
        padding: 30px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
    }

    .logo-section {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .logo-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #228B22 0%, #32CD32 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 22px;
        box-shadow: 0 4px 12px rgba(34, 139, 34, 0.3);
    }

    .sidebar-header h2 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }

    .sidebar-header p {
        font-size: 11px;
        opacity: 0.85;
        letter-spacing: 0.3px;
    }

    .nav-menu {
        list-style: none;
        padding: 20px 0;
    }

    .nav-item {
        margin: 0;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 25px;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        font-size: 13px;
        font-weight: 500;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        border-left-color: #228B22;
        color: white;
        padding-left: 30px;
    }

    .nav-link.active {
        background: rgba(255, 255, 255, 0.15);
        border-left-color: #228B22;
        color: white;
        font-weight: 600;
    }

    .nav-link i {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .nav-section-title {
        padding: 16px 25px 10px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: rgba(255, 255, 255, 0.5);
        font-weight: 700;
        margin-top: 12px;
    }

    @media (max-width: 1024px) {
        .custom-sidebar {
            width: 80px;
        }
        .sidebar-header h2,
        .sidebar-header p,
        .nav-link span,
        .nav-section-title {
            display: none;
        }
        .nav-link {
            justify-content: center;
        }
    }

    .custom-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }
</style>

<aside class="custom-sidebar">
    <div class="sidebar-header">
        <div class="logo-section">
            <div class="logo-icon">🏥</div>
            <div>
                <h2>HSC</h2>
                <p>Zimbabwe</p>
            </div>
        </div>
    </div>

    <nav>
        <ul class="nav-menu">
            @foreach($items as $item)
                @if(isset($item['section']))
                    <div class="nav-section-title">{{ $item['section'] }}</div>
                @else
                    <li class="nav-item">
                        <a href="{{ $item['url'] }}" class="nav-link {{ $item['active'] ?? false ? 'active' : '' }}">
                            <i>{{ $item['icon'] }}</i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>
</aside>
