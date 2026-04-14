<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'danger' => Color::Rose,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
                'gray' => Color::Slate,
            ])
            ->font('Inter')
            ->sidebarFullyCollapsibleOnDesktop()
            ->databaseNotifications()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn (): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString('
                    <style>
                        /* Modern, Clean SaaS Design for Filament */
                        :root {
                            --app-bg: #fdfdfd;
                            --border-color: #eaecf0;
                            --card-shadow: 0 1px 3px rgba(16, 24, 40, 0.1), 0 1px 2px rgba(16, 24, 40, 0.06);
                            --hover-bg: #f9fafb;
                            --selected-bg: #eff6ff;
                            --selected-border: #93c5fd;
                        }
                        
                        .dark {
                            --app-bg: #0f172a;
                            --border-color: #1e293b;
                            --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
                            --hover-bg: #1e293b;
                            --selected-bg: rgba(59, 130, 246, 0.1);
                            --selected-border: #3b82f6;
                        }
                        
                        body {
                            background-color: var(--app-bg) !important;
                        }

                        /* Topbar & Sidebar */
                        .fi-topbar {
                            background: var(--app-bg) !important;
                            border-bottom: 1px solid var(--border-color) !important;
                            box-shadow: none !important;
                        }
                        
                        .fi-sidebar {
                            background: var(--app-bg) !important;
                            border-right: 1px solid var(--border-color) !important;
                        }

                        /* Cards & Widgets */
                        .fi-wi, .fi-ta, .fi-fo-section {
                            background-color: #ffffff !important;
                            border: 1px solid var(--border-color) !important;
                            border-radius: 0.75rem !important;
                            box-shadow: var(--card-shadow) !important;
                            transition: all 0.2s ease !important;
                        }
                        .dark .fi-wi, .dark .fi-ta, .dark .fi-fo-section {
                            background-color: #0f172a !important;
                        }

                        /* Table Styling */
                        .fi-ta-ctn {
                            border-radius: 0.75rem !important;
                            overflow: hidden !important;
                        }
                        
                        .fi-ta-table {
                            border-collapse: separate !important;
                            border-spacing: 0 !important;
                        }

                        .fi-ta-row {
                            border-bottom: 1px solid var(--border-color) !important;
                            transition: all 0.2s ease !important;
                        }

                        .fi-ta-row:hover {
                            background-color: var(--hover-bg) !important;
                        }

                        /* Interactive Table Row */
                        .fi-ta-row.fi-selected, 
                        .fi-ta-row:has(input[type="checkbox"]:checked) {
                            background-color: var(--selected-bg) !important;
                            border-radius: 6px !important;
                            border: 1px solid var(--selected-border) !important;
                            box-shadow: inset 2px 0 0 0 #3b82f6 !important;
                        }

                        /* Interactive Buttons */
                        button, a.fi-btn {
                            border-radius: 0.5rem !important;
                            font-weight: 500 !important;
                        }

                        /* Badges */
                        .fi-badge {
                            border-radius: 9999px !important;
                            padding: 0.25rem 0.75rem !important;
                            font-weight: 500 !important;
                            text-transform: capitalize !important;
                            display: inline-flex !important;
                            align-items: center !important;
                            gap: 0.375rem !important;
                        }
                        
                        .fi-badge::before {
                            content: "";
                            display: inline-block;
                            width: 6px;
                            height: 6px;
                            border-radius: 50%;
                            background-color: currentColor;
                        }
                        
                        /* Input & Search */
                        .fi-input-wrp {
                            border-radius: 0.5rem !important;
                            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
                            border: 1px solid var(--border-color) !important;
                        }

                        .fi-sidebar-item-active > a {
                            background-color: var(--hover-bg) !important;
                            color: #111827 !important;
                            font-weight: 600 !important;
                        }
                        .dark .fi-sidebar-item-active > a {
                            color: #f8fafc !important;
                        }
                    </style>

                ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsGlassOverview::class,
                \App\Filament\Widgets\TicketsChart::class,
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
