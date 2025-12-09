// Dashboard JavaScript
$(document).ready(function () {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Add animation classes to cards
    $('.card').addClass('fade-in');

    // Add staggered animation to statistics cards
    $('.col-xl-3 .card').each(function (index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });

    // Real-time clock update
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleString('vi-VN', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        $('.clock-display').text(timeString);
    }

    // Update clock every second
    setInterval(updateClock, 1000);
    updateClock();

    // Auto-refresh dashboard data every 5 minutes
    setInterval(function () {
        refreshDashboardData();
    }, 300000);

    // Refresh dashboard data function
    function refreshDashboardData() {
        $.ajax({
            url: 'ajax/dashboard_stats.php',
            method: 'GET',
            success: function (response) {
                if (response.success) {
                    updateStatistics(response.data);
                }
            },
            error: function () {
                console.log('Failed to refresh dashboard data');
            }
        });
    }

    // Update statistics on the page
    function updateStatistics(data) {
        // Update counters with animation
        animateCounter('.total-products', data.total_products);
        animateCounter('.total-users', data.total_users);
        animateCounter('.total-orders', data.total_orders);
        animateCounter('.monthly-revenue', data.monthly_revenue);

        // Update badges
        $('.out-of-stock-badge').text(data.out_of_stock);
        $('.pending-orders-badge').text(data.pending_orders);
        $('.pending-reviews-badge').text(data.pending_reviews);
    }

    // Animate counter function
    function animateCounter(selector, targetValue) {
        const $element = $(selector);
        const currentValue = parseInt($element.text().replace(/[^\d]/g, '')) || 0;
        const increment = (targetValue - currentValue) / 50;
        let current = currentValue;

        const timer = setInterval(function () {
            current += increment;
            if ((increment > 0 && current >= targetValue) ||
                (increment < 0 && current <= targetValue)) {
                current = targetValue;
                clearInterval(timer);
            }

            if (selector.includes('revenue')) {
                $element.text(formatCurrency(current));
            } else {
                $element.text(formatNumber(current));
            }
        }, 20);
    }

    // Format number with commas
    function formatNumber(num) {
        return Math.floor(num).toLocaleString('vi-VN');
    }

    // Format currency
    function formatCurrency(num) {
        return Math.floor(num).toLocaleString('vi-VN') + ' VNĐ';
    }

    // Chart hover effects
    $('.chart-container').hover(
        function () {
            $(this).addClass('chart-hover');
        },
        function () {
            $(this).removeClass('chart-hover');
        }
    );

    // Table row click effects
    $('.table-hover tbody tr').click(function () {
        $('.table-hover tbody tr').removeClass('table-active');
        $(this).addClass('table-active');
    });

    // Quick action cards hover effect
    $('.border-dashed').hover(
        function () {
            $(this).find('i').addClass('fa-bounce');
        },
        function () {
            $(this).find('i').removeClass('fa-bounce');
        }
    );

    // Notification system
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="alert alert-${type} alert-dismissible fade show notification-toast" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        $('.notification-container').append(notification);

        // Auto remove after 5 seconds
        setTimeout(function () {
            notification.fadeOut(function () {
                $(this).remove();
            });
        }, 5000);
    }

    // Export dashboard data
    $('.export-btn').click(function () {
        const format = $(this).data('format');
        exportDashboardData(format);
    });

    function exportDashboardData(format) {
        $.ajax({
            url: 'ajax/export_dashboard.php',
            method: 'POST',
            data: { format: format },
            success: function (response) {
                if (response.success) {
                    // Create download link
                    const link = document.createElement('a');
                    link.href = response.file_url;
                    link.download = `dashboard_report_${new Date().toISOString().split('T')[0]}.${format}`;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    showNotification('Báo cáo đã được xuất thành công!', 'success');
                } else {
                    showNotification('Có lỗi xảy ra khi xuất báo cáo!', 'danger');
                }
            },
            error: function () {
                showNotification('Có lỗi xảy ra khi xuất báo cáo!', 'danger');
            }
        });
    }

    // Search functionality
    $('.search-input').on('input', function () {
        const searchTerm = $(this).val().toLowerCase();
        const tableId = $(this).data('table');

        $(`#${tableId} tbody tr`).each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Filter functionality
    $('.filter-select').change(function () {
        const filterValue = $(this).val();
        const tableId = $(this).data('table');
        const columnIndex = $(this).data('column');

        $(`#${tableId} tbody tr`).each(function () {
            const cellValue = $(this).find(`td:eq(${columnIndex})`).text();
            if (filterValue === '' || cellValue.includes(filterValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Print dashboard
    $('.print-btn').click(function () {
        window.print();
    });

    // Fullscreen toggle
    $('.fullscreen-btn').click(function () {
        const element = document.documentElement;

        if (!document.fullscreenElement) {
            element.requestFullscreen().catch(err => {
                console.log('Error attempting to enable fullscreen:', err);
            });
        } else {
            document.exitFullscreen();
        }
    });

    // Keyboard shortcuts
    $(document).keydown(function (e) {
        // Ctrl + R to refresh
        if (e.ctrlKey && e.keyCode === 82) {
            e.preventDefault();
            refreshDashboardData();
            showNotification('Đã làm mới dữ liệu dashboard!', 'info');
        }

        // Ctrl + P to print
        if (e.ctrlKey && e.keyCode === 80) {
            e.preventDefault();
            window.print();
        }

        // Ctrl + F to focus search
        if (e.ctrlKey && e.keyCode === 70) {
            e.preventDefault();
            $('.search-input').focus();
        }
    });

    // Responsive table handling
    function handleResponsiveTables() {
        $('.table-responsive').each(function () {
            const $table = $(this);
            const $wrapper = $table.parent();

            if ($table.width() > $wrapper.width()) {
                $wrapper.addClass('table-scrollable');
            } else {
                $wrapper.removeClass('table-scrollable');
            }
        });
    }

    // Handle window resize
    $(window).resize(function () {
        handleResponsiveTables();
    });

    // Initial call
    handleResponsiveTables();

    // Loading states
    function showLoading(element) {
        $(element).addClass('loading');
        $(element).append('<div class="loading-spinner"></div>');
    }

    function hideLoading(element) {
        $(element).removeClass('loading');
        $(element).find('.loading-spinner').remove();
    }

    // Auto-save dashboard preferences
    function saveDashboardPreferences() {
        const preferences = {
            theme: $('body').hasClass('dark-mode') ? 'dark' : 'light',
            layout: $('.dashboard-layout').attr('data-layout') || 'default',
            refreshInterval: localStorage.getItem('refreshInterval') || 300000
        };

        localStorage.setItem('dashboardPreferences', JSON.stringify(preferences));
    }

    // Load dashboard preferences
    function loadDashboardPreferences() {
        const preferences = JSON.parse(localStorage.getItem('dashboardPreferences') || '{}');

        if (preferences.theme === 'dark') {
            $('body').addClass('dark-mode');
        }

        if (preferences.layout) {
            $('.dashboard-layout').attr('data-layout', preferences.layout);
        }

        if (preferences.refreshInterval) {
            localStorage.setItem('refreshInterval', preferences.refreshInterval);
        }
    }

    // Load preferences on page load
    loadDashboardPreferences();

    // Save preferences before page unload
    $(window).on('beforeunload', function () {
        saveDashboardPreferences();
    });

    // Theme toggle
    $('.theme-toggle').click(function () {
        $('body').toggleClass('dark-mode');
        saveDashboardPreferences();
    });

    // Layout toggle
    $('.layout-toggle').click(function () {
        const currentLayout = $('.dashboard-layout').attr('data-layout') || 'default';
        const newLayout = currentLayout === 'default' ? 'compact' : 'default';
        $('.dashboard-layout').attr('data-layout', newLayout);
        saveDashboardPreferences();
    });

    // Performance monitoring
    function monitorPerformance() {
        const startTime = performance.now();

        $(window).on('load', function () {
            const loadTime = performance.now() - startTime;
            console.log(`Dashboard loaded in ${loadTime.toFixed(2)}ms`);

            if (loadTime > 3000) {
                showNotification('Dashboard tải chậm, vui lòng kiểm tra kết nối!', 'warning');
            }
        });
    }

    // Initialize performance monitoring
    monitorPerformance();

    // Error handling
    $(document).ajaxError(function (event, xhr, settings, error) {
        console.error('Ajax error:', error);
        showNotification('Có lỗi xảy ra khi tải dữ liệu!', 'danger');
    });

    // Success handling
    $(document).ajaxSuccess(function (event, xhr, settings) {
        if (xhr.responseJSON && xhr.responseJSON.message) {
            showNotification(xhr.responseJSON.message, 'success');
        }
    });
});

// Additional utility functions
const DashboardUtils = {
    // Format date
    formatDate: function (date) {
        return new Date(date).toLocaleDateString('vi-VN');
    },

    // Format datetime
    formatDateTime: function (date) {
        return new Date(date).toLocaleString('vi-VN');
    },

    // Calculate percentage change
    calculatePercentageChange: function (oldValue, newValue) {
        if (oldValue === 0) return newValue > 0 ? 100 : 0;
        return ((newValue - oldValue) / oldValue) * 100;
    },

    // Generate random color
    getRandomColor: function () {
        const colors = [
            '#667eea', '#764ba2', '#f093fb', '#f5576c',
            '#4facfe', '#00f2fe', '#fa709a', '#fee140'
        ];
        return colors[Math.floor(Math.random() * colors.length)];
    },

    // Debounce function
    debounce: function (func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    // Throttle function
    throttle: function (func, limit) {
        let inThrottle;
        return function () {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}; 