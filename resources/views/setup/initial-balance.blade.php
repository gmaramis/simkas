@extends('layouts.dashboard')

@section('title', 'Setup Saldo Awal')

@section('content')
<style>
    .main-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    .setup-card {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .setup-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        border-radius: 20px 20px 0 0;
    }
    
    .header-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    
    .header-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .header-icon i {
        font-size: 1.5rem;
        color: white;
    }
    
    .header-text {
        flex: 1;
    }
    
    .header-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        margin: 0 0 0.5rem 0;
    }
    
    .header-subtitle {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.8);
        margin: 0 0 1rem 0;
    }
    
    .header-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: white;
    }
    
    /* Responsive adjustments for header */
    @media (max-width: 768px) {
        .setup-header {
            padding: 1.5rem;
        }
        
        .header-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .header-icon {
            width: 50px;
            height: 50px;
        }
        
        .header-icon i {
            font-size: 1.2rem;
        }
        
        .header-title {
            font-size: 1.5rem;
        }
        
        .header-subtitle {
            font-size: 0.9rem;
        }
    }
    .setup-body {
        background: #f8f9fa;
        padding: 2rem;
    }
    .config-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border-left: 5px solid #667eea;
    }
    .config-header {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f1f3f4;
    }
    .config-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
    .config-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0;
    }
    .config-subtitle {
        color: #718096;
        font-size: 0.95rem;
        margin: 0.5rem 0 0 0;
    }
    .form-group-enhanced {
        margin-bottom: 2rem;
    }
    .form-label-enhanced {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        font-size: 1rem;
    }
    .form-control-enhanced {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }
    .form-control-enhanced:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-2px);
    }
    .form-help {
        color: #718096;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
    }
    .date-display {
        background: linear-gradient(135deg, #e6fffa 0%, #b2f5ea 100%);
        border: 2px solid #38b2ac;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        font-weight: 600;
        color: #234e52;
    }
    .table-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    .btn-setup {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 15px;
        padding: 1rem 2.5rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
    .btn-setup:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        color: white;
    }
    .badge-migration {
        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        color: #8b4513;
        border-radius: 25px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(252, 182, 159, 0.3);
    }
    .floating-elements {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        overflow: hidden;
    }
    .floating-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 6s ease-in-out infinite;
    }
    .floating-circle:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    .floating-circle:nth-child(2) {
        width: 120px;
        height: 120px;
        top: 60%;
        right: 15%;
        animation-delay: 2s;
    }
    .floating-circle:nth-child(3) {
        width: 60px;
        height: 60px;
        top: 40%;
        right: 30%;
        animation-delay: 4s;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    .form-group-enhanced.focused .form-control-enhanced {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
    }
    .form-group-enhanced.focused .form-label-enhanced {
        color: #667eea;
    }
    .animate__animated {
        animation-duration: 1s;
        animation-fill-mode: both;
    }
    .animate__pulse {
        animation-name: pulse;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* Font Awesome icon fixes */
    .fas, .far, .fab, .fal, .fa {
        font-family: "Font Awesome 6 Free", "Font Awesome 6 Pro", "Font Awesome 6 Brands" !important;
        font-weight: 900;
        display: inline-block;
        font-style: normal;
        font-variant: normal;
        text-rendering: auto;
        line-height: 1;
    }
    
    /* Ensure all icons are visible */
    i[class*="fa-"] {
        display: inline-block !important;
        font-style: normal !important;
        font-variant: normal !important;
        text-rendering: auto !important;
        line-height: 1 !important;
    }
    
    /* Fallback for missing icons */
    .fa-coins::before { content: "\f51e"; }
    .fa-cog::before { content: "\f013"; }
    .fa-calendar-alt::before { content: "\f073"; }
    .fa-sticky-note::before { content: "\f249"; }
    .fa-info-circle::before { content: "\f05a"; }
    .fa-calendar-check::before { content: "\f274"; }
    .fa-table::before { content: "\f0ce"; }
    .fa-money-bill-wave::before { content: "\f53a"; }
    .fa-check-circle::before { content: "\f058"; }
    .fa-exclamation::before { content: "\f12a"; }
    .fa-calculator::before { content: "\f1ec"; }
    .fa-save::before { content: "\f0c7"; }
    .fa-arrow-left::before { content: "\f060"; }
    .fa-spinner::before { content: "\f110"; }
    .fa-database::before { content: "\f1c0"; }
    .fa-church::before { content: "\f51d"; }
    .fa-tachometer-alt::before { content: "\f3fd"; }
    .fa-exchange-alt::before { content: "\f362"; }
    .fa-receipt::before { content: "\f543"; }
    .fa-chart-line::before { content: "\f201"; }
    .fa-users::before { content: "\f0c0"; }
    .fa-list-alt::before { content: "\f022"; }
    .fa-user::before { content: "\f007"; }
    .fa-sign-out-alt::before { content: "\f2f5"; }
    .fa-bell::before { content: "\f0f3"; }
    .fa-bars::before { content: "\f0c9"; }
    
    /* Panduan section icon fixes */
    .alert-info .bg-primary,
    .alert-info .bg-success,
    .alert-info .bg-warning {
        border: 2px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .alert-info .bg-primary i,
    .alert-info .bg-success i,
    .alert-info .bg-warning i {
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.2));
    }
    
    /* Ensure icon visibility with better contrast */
    .alert-info .bg-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    }
    
    .alert-info .bg-success {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
    }
    
    .alert-info .bg-warning {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
    }
    
    /* Guide Section Styles */
    .guide-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }
    
    .guide-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .guide-header {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .guide-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        box-shadow: 0 8px 20px rgba(251, 191, 36, 0.3);
    }
    
    .guide-icon i {
        font-size: 1.5rem;
        color: white;
    }
    
    .guide-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    
    .guide-subtitle {
        color: #6b7280;
        font-size: 1rem;
        margin: 0.5rem 0 0 0;
    }
    
    .guide-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
    
    .guide-step {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .guide-step::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .guide-step:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    
    .step-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        flex-shrink: 0;
    }
    
    .step-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        flex-shrink: 0;
    }
    
    .guide-step:nth-child(1) .step-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    }
    
    .guide-step:nth-child(2) .step-icon {
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    }
    
    .guide-step:nth-child(3) .step-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .step-icon i {
        font-size: 1.3rem;
        color: white;
    }
    
    .step-content {
        flex: 1;
    }
    
    .step-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.5rem 0;
    }
    
    .step-description {
        color: #6b7280;
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.4;
    }
    
    /* Responsive adjustments for guide */
    @media (max-width: 768px) {
        .guide-steps {
            grid-template-columns: 1fr;
        }
        
        .guide-step {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .step-content {
            text-align: center;
        }
    }
    
    /* Warning Section Styles */
    .warning-section {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 2px solid #f59e0b;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .warning-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .warning-header {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
    }
    
    .warning-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
    }
    
    .warning-icon i {
        font-size: 1.5rem;
        color: white;
    }
    
    .warning-content {
        flex: 1;
    }
    
    .warning-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #92400e;
        margin: 0 0 1rem 0;
    }
    
    .warning-text {
        color: #92400e;
        font-size: 1rem;
        line-height: 1.6;
        margin: 0;
    }
    
    /* Footer Section Styles */
    .footer-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
    }
    
    .footer-info {
        flex: 1;
    }
    
    .calculation-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .calc-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }
    
    .calc-icon i {
        font-size: 1.2rem;
        color: white;
    }
    
    .calc-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
    }
    
    .calc-subtitle {
        font-size: 0.85rem;
        color: #6b7280;
        margin: 0;
    }
    
    .footer-actions {
        display: flex;
        gap: 1rem;
        flex-shrink: 0;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        color: #6b7280;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .btn-back:hover {
        background: #f9fafb;
        border-color: #d1d5db;
        color: #374151;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-decoration: none;
    }
    
    .btn-setup {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        cursor: pointer;
    }
    
    .btn-setup:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-setup:active {
        transform: translateY(-1px);
    }
    
    /* Responsive adjustments for footer */
    @media (max-width: 768px) {
        .footer-section {
            flex-direction: column;
            align-items: stretch;
            gap: 1.5rem;
        }
        
        .footer-actions {
            flex-direction: column;
            gap: 1rem;
        }
        
        .btn-back,
        .btn-setup {
            justify-content: center;
        }
    }
    
    /* POS Data Section Styles */
    .pos-data-section {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }
    
    .pos-header {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 3px solid #f1f3f4;
    }
    
    .pos-header-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }
    
    .pos-header-icon i {
        font-size: 1.8rem;
        color: white;
    }
    
    .pos-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0;
    }
    
    .pos-subtitle {
        color: #718096;
        font-size: 1rem;
        margin: 0.5rem 0 0 0;
    }
    
    .pos-cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 1.5rem;
    }
    
    .pos-card {
        background: #fafafa;
        border: 2px solid #e2e8f0;
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .pos-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .pos-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    
    .pos-card.input-active {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }
    
    .pos-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }
    
    .pos-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .pos-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(240, 147, 251, 0.3);
    }
    
    .pos-icon i {
        font-size: 1.3rem;
        color: white;
    }
    
    .pos-info {
        flex: 1;
    }
    
    .pos-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0 0 0.5rem 0;
    }
    
    .pos-description {
        color: #718096;
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.4;
    }
    
    .pos-status {
        flex-shrink: 0;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .status-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    
    .status-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }
    
    .status-badge i {
        margin-right: 0.5rem;
    }
    
    .pos-card-body {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .balance-input-section {
        position: relative;
    }
    
    .balance-label {
        display: block;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }
    
    .balance-input-group {
        position: relative;
        display: flex;
        align-items: center;
        background: #f8f9fa;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .balance-input-group:focus-within {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        background: white;
    }
    
    .currency-prefix {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 1.25rem;
        font-weight: 700;
        font-size: 1rem;
        border-right: 1px solid rgba(255,255,255,0.2);
    }
    
    .balance-input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 1rem 1.25rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        outline: none;
    }
    
    .balance-input:focus {
        background: white;
    }
    
    .balance-input::placeholder {
        color: #a0aec0;
        font-weight: 400;
    }
    
    .balance-help {
        color: #718096;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .pos-cards-container {
            grid-template-columns: 1fr;
        }
        
        .pos-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .pos-status {
            align-self: flex-end;
        }
    }
</style>

<div class="main-container">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card setup-card">
                    <div class="card-header setup-header text-white">
                        <div class="header-content">
                            <div class="header-icon">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="header-text">
                                <h2 class="header-title">Setup Saldo Awal Sistem</h2>
                                <p class="header-subtitle">Migrasi dari Excel ke Sistem Digital</p>
                                <span class="header-badge">
                                    <i class="fas fa-database"></i>
                                    Data Migration
                                </span>
                            </div>
                        </div>
                    </div>
                
                <div class="setup-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible border-0 shadow-sm">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Setup Berhasil!</h6>
                                    <p class="mb-0">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible border-0 shadow-sm">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-circle fa-2x mr-3 text-danger"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Terjadi Kesalahan!</h6>
                                    <p class="mb-0">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="guide-section">
                        <div class="guide-header">
                            <div class="guide-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="guide-content">
                                <h3 class="guide-title">Panduan Setup Saldo Awal</h3>
                                <p class="guide-subtitle">Ikuti langkah-langkah berikut untuk setup saldo awal sistem</p>
                            </div>
                        </div>
                        
                        <div class="guide-steps">
                            <div class="guide-step">
                                <div class="step-number">1</div>
                                <div class="step-icon">
                                    <i class="fas fa-database"></i>
                                </div>
                                <div class="step-content">
                                    <h4 class="step-title">Masukkan Saldo Akhir</h4>
                                    <p class="step-description">Dari Excel untuk setiap POS</p>
                                </div>
                            </div>
                            
                            <div class="guide-step">
                                <div class="step-number">2</div>
                                <div class="step-icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div class="step-content">
                                    <h4 class="step-title">Tanggal Setup</h4>
                                    <p class="step-description">Sebagai awal sistem</p>
                                </div>
                            </div>
                            
                            <div class="guide-step">
                                <div class="step-number">3</div>
                                <div class="step-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div class="step-content">
                                    <h4 class="step-title">Sistem Siap</h4>
                                    <p class="step-description">Untuk transaksi baru</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('setup.store-initial-balance') }}" method="POST">
                        @csrf
                        
                        <div class="config-section">
                            <div class="config-header">
                                <div class="config-icon">
                                    <i class="fas fa-cog text-white fa-lg"></i>
                                </div>
                                <div>
                                    <h3 class="config-title">Konfigurasi Setup</h3>
                                    <p class="config-subtitle">Atur tanggal dan catatan untuk migrasi sistem</p>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group-enhanced">
                                        <label for="setup_date" class="form-label-enhanced">
                                            <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                                            Tanggal Setup
                                        </label>
                                        <input type="date" 
                                               class="form-control form-control-enhanced @error('setup_date') is-invalid @enderror" 
                                               id="setup_date" 
                                               name="setup_date" 
                                               value="{{ old('setup_date', now()->format('Y-m-d')) }}"
                                               required>
                                        @error('setup_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-help">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Tanggal ini akan menjadi tanggal awal sistem
                                        </div>
                                        <div class="date-display" id="date-display">
                                            <i class="fas fa-calendar-check mr-2"></i>
                                            <span id="selected-date">{{ now()->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group-enhanced">
                                        <label for="notes" class="form-label-enhanced">
                                            <i class="fas fa-sticky-note mr-2 text-primary"></i>
                                            Catatan (Opsional)
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-enhanced" 
                                               id="notes" 
                                               name="notes" 
                                               value="{{ old('notes') }}"
                                               placeholder="Contoh: Migrasi dari Excel September 2024">
                                        <div class="form-help">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Catatan untuk dokumentasi migrasi
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="pos-data-section">
                            <div class="pos-header">
                                <div class="pos-header-icon">
                                    <i class="fas fa-table"></i>
                                </div>
                                <div class="pos-header-content">
                                    <h3 class="pos-title">Data Saldo POS</h3>
                                    <p class="pos-subtitle">Masukkan saldo akhir dari Excel untuk setiap POS</p>
                                </div>
                            </div>
                            
                            <div class="pos-cards-container">
                                @foreach($pos as $index => $posItem)
                                <div class="pos-card" data-pos-id="{{ $posItem->id }}">
                                    <div class="pos-card-header">
                                        <div class="pos-number">{{ $index + 1 }}</div>
                                        <div class="pos-icon">
                                            <i class="fas fa-coins"></i>
                                        </div>
                                        <div class="pos-info">
                                            <h4 class="pos-name">{{ $posItem->name }}</h4>
                                            <p class="pos-description">{{ $posItem->description }}</p>
                                        </div>
                                        <div class="pos-status">
                                            @if($posItem->current_balance > 0)
                                                <span class="status-badge status-success">
                                                    <i class="fas fa-check"></i>
                                                    Sudah ada saldo
                                                </span>
                                            @else
                                                <span class="status-badge status-warning">
                                                    <i class="fas fa-exclamation"></i>
                                                    Belum diset
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="pos-card-body">
                                        <div class="balance-input-section">
                                            <label class="balance-label">
                                                <i class="fas fa-money-bill-wave mr-2"></i>
                                                Saldo Excel
                                            </label>
                                            <div class="balance-input-group">
                                                <div class="currency-prefix">Rp</div>
                                                <input type="number" 
                                                       class="balance-input @error('pos_balances.' . $posItem->id) is-invalid @enderror" 
                                                       name="pos_balances[{{ $posItem->id }}]" 
                                                       value="{{ old('pos_balances.' . $posItem->id, 0) }}"
                                                       min="0" 
                                                       step="1000"
                                                       placeholder="0"
                                                       required>
                                                @error('pos_balances.' . $posItem->id)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="balance-help">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Masukkan saldo akhir dari Excel
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="warning-section">
                            <div class="warning-header">
                                <div class="warning-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="warning-content">
                                    <h4 class="warning-title">Peringatan Penting!</h4>
                                    <p class="warning-text">
                                        <strong>Pastikan saldo yang dimasukkan sesuai dengan saldo akhir di Excel.</strong> 
                                        Setelah setup, sistem akan mulai mencatat transaksi baru dan tidak dapat diubah.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="footer-section">
                            <div class="footer-info">
                                <div class="calculation-info">
                                    <div class="calc-icon">
                                        <i class="fas fa-calculator"></i>
                                    </div>
                                    <div class="calc-content">
                                        <h6 class="calc-title">Total saldo akan dihitung otomatis</h6>
                                        <p class="calc-subtitle">Real-time calculation</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="footer-actions">
                                <a href="{{ route('dashboard') }}" class="btn-back">
                                    <i class="fas fa-arrow-left"></i>
                                    <span>Kembali ke Dashboard</span>
                                </a>
                                <button type="submit" class="btn-setup">
                                    <i class="fas fa-save"></i>
                                    <span>Setup Saldo Awal</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Check and fix Font Awesome icons
    function checkFontAwesome() {
        const testIcon = document.createElement('i');
        testIcon.className = 'fas fa-check';
        testIcon.style.position = 'absolute';
        testIcon.style.left = '-9999px';
        document.body.appendChild(testIcon);
        
        const computedStyle = window.getComputedStyle(testIcon, ':before');
        const content = computedStyle.getPropertyValue('content');
        
        if (!content || content === 'none' || content === '""') {
            console.warn('Font Awesome icons not loading, applying fallbacks');
            // Apply fallback styles
            const style = document.createElement('style');
            style.textContent = `
                .fa-coins::before { content: "💰"; }
                .fa-cog::before { content: "⚙️"; }
                .fa-calendar-alt::before { content: "📅"; }
                .fa-sticky-note::before { content: "📝"; }
                .fa-info-circle::before { content: "ℹ️"; }
                .fa-calendar-check::before { content: "✅"; }
                .fa-table::before { content: "📊"; }
                .fa-money-bill-wave::before { content: "💵"; }
                .fa-check-circle::before { content: "✅"; }
                .fa-exclamation::before { content: "⚠️"; }
                .fa-calculator::before { content: "🧮"; }
                .fa-save::before { content: "💾"; }
                .fa-arrow-left::before { content: "←"; }
                .fa-spinner::before { content: "⟳"; }
                .fa-database::before { content: "🗄️"; }
            `;
            document.head.appendChild(style);
        }
        
        document.body.removeChild(testIcon);
    }
    
    // Run icon check
    checkFontAwesome();
    
    // Fix panduan section icons specifically
    function fixPanduanIcons() {
        const panduanIcons = [
            { selector: '.fa-database', fallback: '🗄️' },
            { selector: '.fa-calendar', fallback: '📅' },
            { selector: '.fa-rocket', fallback: '🚀' }
        ];
        
        panduanIcons.forEach(icon => {
            const elements = document.querySelectorAll(icon.selector);
            elements.forEach(element => {
                const computedStyle = window.getComputedStyle(element, ':before');
                const content = computedStyle.getPropertyValue('content');
                
                if (!content || content === 'none' || content === '""') {
                    element.style.setProperty('content', `"${icon.fallback}"`, 'important');
                    element.style.fontSize = '1.2em';
                }
            });
        });
    }
    
    // Run panduan icon fix
    fixPanduanIcons();
    
    // Format date for display
    function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { 
            day: '2-digit', 
            month: 'long', 
            year: 'numeric' 
        };
        return date.toLocaleDateString('id-ID', options);
    }
    
    // Update date display when date input changes
    $('#setup_date').on('change', function() {
        const selectedDate = $(this).val();
        if (selectedDate) {
            $('#selected-date').text(formatDate(selectedDate));
            $('#date-display').addClass('animate__animated animate__pulse');
            setTimeout(() => {
                $('#date-display').removeClass('animate__animated animate__pulse');
            }, 1000);
        }
    });
    
    // Calculate total with animation
    function calculateTotal() {
        let total = 0;
        $('input[name^="pos_balances"]').each(function() {
            let value = $(this).val() || 0;
            total += parseInt(value);
        });
        
        if ($('#total-display').length === 0) {
            $('<div id="total-display" class="alert alert-info border-0 shadow-sm mt-3"><div class="d-flex justify-content-between align-items-center"><div class="d-flex align-items-center"><div class="bg-info rounded-circle p-2 me-3"><i class="fas fa-calculator text-white"></i></div><div><h6 class="mb-0 fw-bold">Total Saldo Keseluruhan</h6><small class="text-muted">Real-time calculation</small></div></div><div class="text-end"><span class="h4 mb-0 text-primary fw-bold">Rp <span id="total-amount">0</span></span></div></div></div>').insertAfter('.table-card');
        }
        
        // Animate number change
        $('#total-amount').animate({
            opacity: 0.5
        }, 100, function() {
            $(this).text(total.toLocaleString('id-ID')).animate({
                opacity: 1
            }, 200);
        });
    }
    
    // Real-time calculation with debounce
    let timeout;
    $('input[name^="pos_balances"]').on('input keyup', function() {
        clearTimeout(timeout);
        timeout = setTimeout(calculateTotal, 300);
        
        // Add visual feedback to the card
        const card = $(this).closest('.pos-card');
        card.addClass('input-active');
        setTimeout(() => {
            card.removeClass('input-active');
        }, 1000);
    });
    
    // Initial calculation
    calculateTotal();
    
    // Add loading animation to submit button
    $('form').on('submit', function() {
        $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);
    });
    
    // Add focus effects to form controls
    $('.form-control-enhanced').on('focus', function() {
        $(this).parent().addClass('focused');
    }).on('blur', function() {
        $(this).parent().removeClass('focused');
    });
});
</script>
@endpush
