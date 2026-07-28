<style>
    .main-content-with-sidebar {
        margin-left: 280px;
        padding: 35px;
        background: linear-gradient(to bottom right, #f5f7fa, #eef2f5);
        min-height: calc(100vh - 64px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 26px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e8ecf1;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--card-accent, linear-gradient(90deg, #228B22, #32CD32));
    }

    .stat-icon-box {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 18px;
        background: var(--icon-bg);
    }

    .stat-value {
        font-size: 32px;
        font-weight: 800;
        color: #1e3a5f;
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-label {
        font-size: 13px;
        font-weight: 600;
        color: #7f8c8d;
        margin-bottom: 14px;
        text-transform: uppercase;
    }

    .stat-change {
        display: inline-flex;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 20px;
        gap: 5px;
    }

    .stat-change.positive {
        background: #e8f5e9;
        color: #228B22;
    }

    .stat-change.negative {
        background: #fce4ec;
        color: #c2185b;
    }

    .activity-card {
        background: white;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecf1;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e3a5f;
        margin-bottom: 26px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 22px;
        background: linear-gradient(180deg, #228B22 0%, #32CD32 100%);
        border-radius: 2px;
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .metric-item {
        padding: 18px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e8ecf1;
    }

    .metric-item-label {
        font-size: 12px;
        color: #7f8c8d;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .metric-item-value {
        font-size: 26px;
        font-weight: 800;
        color: #1e3a5f;
    }

    .alert-box {
        padding: 20px 22px;
        border-radius: 10px;
        border-left: 4px solid;
        margin-bottom: 16px;
    }

    .alert-critical {
        background: #fef5f5;
        border-color: #c2185b;
    }

    .alert-warning {
        background: #fffbf0;
        border-color: #f57c00;
    }

    .alert-success {
        background: #f1f8f4;
        border-color: #228B22;
    }

    .badge {
        display: inline-flex;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 10px;
    }

    .badge-critical {
        background: #f8bbd0;
        color: #880e4f;
    }

    .progress-bar {
        height: 6px;
        background: #e8ecf1;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 14px;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #228B22, #32CD32);
        border-radius: 10px;
    }

    .quick-action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .quick-action-btn {
        background: white;
        border: 2px solid #e8ecf1;
        padding: 22px;
        border-radius: 10px;
        font-weight: 700;
        text-align: center;
        transition: all 0.3s;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: #1e3a5f;
        font-size: 13px;
    }

    .quick-action-btn:hover {
        border-color: #228B22;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(34, 139, 34, 0.12);
    }

    .quick-action-icon {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #228B22 0%, #32CD32 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    @media (max-width: 1024px) {
        .main-content-with-sidebar {
            margin-left: 80px;
        }
    }
</style>
