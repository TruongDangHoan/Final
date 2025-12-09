// Modern Dark UI Dashboard JavaScript

class DashboardManager {
    constructor() {
        this.charts = {};
        this.currentTimeRange = '6m';
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeCharts();
        this.startAutoRefresh();
        this.addAnimations();
    }

    setupEventListeners() {
        // Time range selector
        document.querySelectorAll('.time-range-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.handleTimeRangeChange(e.target.dataset.range);
            });
        });

        // Refresh button
        const refreshBtn = document.getElementById('refresh-dashboard');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshData());
        }

        // Export buttons
        document.getElementById('export-csv')?.addEventListener('click', () => this.exportData('csv'));
        document.getElementById('export-pdf')?.addEventListener('click', () => this.exportData('pdf'));
    }

    initializeCharts() {
        this.createRevenueChart();
        this.createOrdersChart();
        this.createCategoryChart();
        this.createStatusChart();
        this.createTimelineChart();
    }

    createRevenueChart() {
        const ctx = document.getElementById('revenueChart');
        if (!ctx) return;

        this.charts.revenue = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{
                    label: 'Doanh Thu (VNĐ)',
                    data: [0, 0, 0, 0, 0, 0, 9346000, 0, 0, 0, 0, 0],
                    borderColor: '#00d4ff',
                    backgroundColor: 'rgba(0, 212, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#00d4ff',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff',
                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
                        borderColor: '#2d2d44',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            },
                            callback: function (value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }

    createOrdersChart() {
        const ctx = document.getElementById('ordersChart');
        if (!ctx) return;

        this.charts.orders = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{
                    label: 'Đơn Hàng',
                    data: [0, 0, 0, 0, 0, 0, 14, 0, 0, 0, 0, 0],
                    backgroundColor: [
                        'rgba(255, 0, 128, 0.8)',
                        'rgba(255, 107, 53, 0.8)',
                        'rgba(255, 215, 0, 0.8)',
                        'rgba(0, 255, 136, 0.8)',
                        'rgba(0, 212, 255, 0.8)',
                        'rgba(138, 43, 226, 0.8)',
                        'rgba(255, 0, 128, 0.8)',
                        'rgba(255, 107, 53, 0.8)',
                        'rgba(255, 215, 0, 0.8)',
                        'rgba(0, 255, 136, 0.8)',
                        'rgba(0, 212, 255, 0.8)',
                        'rgba(138, 43, 226, 0.8)'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 1,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff',
                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#ff0080',
                        bodyColor: '#ffffff',
                        borderColor: '#2d2d44',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            },
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    createCategoryChart() {
        const ctx = document.getElementById('categoryChart');
        if (!ctx) return;

        this.charts.category = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hoodie', 'T-shirt', 'Shorts', 'Trousers'],
                datasets: [{
                    data: [4, 2, 3, 3],
                    backgroundColor: [
                        '#00d4ff',
                        '#ff0080',
                        '#00ff88',
                        '#ff6b35'
                    ],
                    borderColor: '#1a1a2e',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#ffffff',
                            font: {
                                size: 12,
                                weight: '600'
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
                        borderColor: '#2d2d44',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' sản phẩm (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    createStatusChart() {
        const ctx = document.getElementById('statusChart');
        if (!ctx) return;

        this.charts.status = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Chờ xử lý', 'Đã hoàn thành', 'Đang vận chuyển'],
                datasets: [{
                    data: [13, 3, 1],
                    backgroundColor: [
                        '#ff6b35',
                        '#00ff88',
                        '#00d4ff'
                    ],
                    borderColor: '#1a1a2e',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#ffffff',
                            font: {
                                size: 12,
                                weight: '600'
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
                        borderColor: '#2d2d44',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' đơn (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    createTimelineChart() {
        const ctx = document.getElementById('timelineChart');
        if (!ctx) return;

        // Tạo dữ liệu timeline cho 7 ngày gần đây
        const dates = [];
        const orders = [];
        const revenue = [];

        for (let i = 6; i >= 0; i--) {
            const date = new Date();
            date.setDate(date.getDate() - i);
            dates.push(date.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit' }));

            // Dữ liệu mẫu - có thể thay thế bằng dữ liệu thực từ API
            orders.push(Math.floor(Math.random() * 5) + 1);
            revenue.push(Math.floor(Math.random() * 1000000) + 500000);
        }

        this.charts.timeline = new Chart(ctx, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Đơn hàng',
                    data: orders,
                    borderColor: '#ff0080',
                    backgroundColor: 'rgba(255, 0, 128, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    yAxisID: 'y'
                }, {
                    label: 'Doanh thu (VNĐ)',
                    data: revenue,
                    borderColor: '#00d4ff',
                    backgroundColor: 'rgba(0, 212, 255, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff',
                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
                        borderColor: '#2d2d44',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (context) {
                                if (context.datasetIndex === 0) {
                                    return 'Đơn hàng: ' + context.parsed.y;
                                } else {
                                    return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 11
                            },
                            callback: function (value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });
    }

    handleTimeRangeChange(range) {
        this.currentTimeRange = range;

        // Cập nhật active state
        document.querySelectorAll('.time-range-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');

        // Cập nhật dữ liệu biểu đồ
        this.updateChartData();
    }

    updateChartData() {
        // Gọi API để lấy dữ liệu mới
        fetch('ajax/dashboard_stats.php?range=' + this.currentTimeRange)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.updateCharts(data.data);
                }
            })
            .catch(error => {
                console.error('Error updating chart data:', error);
            });
    }

    updateCharts(data) {
        // Cập nhật biểu đồ doanh thu
        if (this.charts.revenue && data.monthly_revenue_data) {
            this.charts.revenue.data.labels = data.monthly_revenue_data.map(item => item.month);
            this.charts.revenue.data.datasets[0].data = data.monthly_revenue_data.map(item => item.revenue);
            this.charts.revenue.update();
        }

        // Cập nhật biểu đồ đơn hàng
        if (this.charts.orders && data.monthly_orders) {
            this.charts.orders.data.labels = data.monthly_orders.map(item => item.month);
            this.charts.orders.data.datasets[0].data = data.monthly_orders.map(item => item.count);
            this.charts.orders.update();
        }
    }

    refreshData() {
        // Hiển thị loading spinner
        const refreshBtn = document.getElementById('refresh-dashboard');
        if (refreshBtn) {
            const originalText = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<span class="loading-spinner"></span> Đang cập nhật...';
            refreshBtn.disabled = true;

            // Gọi API refresh
            fetch('ajax/dashboard_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.updateDashboardStats(data.data);
                        this.updateCharts(data.data);
                        this.showNotification('Cập nhật thành công!', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error refreshing data:', error);
                    this.showNotification('Lỗi khi cập nhật dữ liệu!', 'error');
                })
                .finally(() => {
                    refreshBtn.innerHTML = originalText;
                    refreshBtn.disabled = false;
                });
        }
    }

    updateDashboardStats(data) {
        // Cập nhật các số liệu thống kê
        const elements = {
            'total-products': data.total_products,
            'total-users': data.total_users,
            'total-orders': data.total_orders,
            'monthly-revenue': data.monthly_revenue,
            'pending-orders': data.pending_orders,
            'out-of-stock': data.out_of_stock,
            'pending-reviews': data.pending_reviews
        };

        Object.keys(elements).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                element.textContent = new Intl.NumberFormat('vi-VN').format(elements[key]);
            }
        });
    }

    startAutoRefresh() {
        // Tự động cập nhật mỗi 5 phút
        setInterval(() => {
            this.refreshData();
        }, 5 * 60 * 1000);
    }

    addAnimations() {
        // Thêm animation cho các card
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('fade-in');
        });

        // Thêm animation cho các số liệu
        const numbers = document.querySelectorAll('.h2');
        numbers.forEach(number => {
            this.animateNumber(number);
        });
    }

    animateNumber(element) {
        const finalValue = parseInt(element.textContent.replace(/,/g, ''));
        const duration = 2000;
        const startTime = performance.now();

        function updateNumber(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            const currentValue = Math.floor(finalValue * progress);
            element.textContent = new Intl.NumberFormat('vi-VN').format(currentValue);

            if (progress < 1) {
                requestAnimationFrame(updateNumber);
            }
        }

        requestAnimationFrame(updateNumber);
    }

    showNotification(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'x-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(toast);

        // Animation in
        setTimeout(() => toast.classList.add('show'), 100);

        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => document.body.removeChild(toast), 300);
        }, 3000);
    }

    exportData(format) {
        const url = `ajax/export_dashboard.php?format=${format}`;
        window.open(url, '_blank');
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    new DashboardManager();
});

// Add toast notification styles
const style = document.createElement('style');
style.textContent = `
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 8px;
        padding: 15px 20px;
        color: var(--dark-text);
        z-index: 9999;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .toast-notification.show {
        transform: translateX(0);
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .toast-success i { color: var(--neon-green); }
    .toast-error i { color: var(--neon-pink); }
    .toast-info i { color: var(--neon-blue); }
`;
document.head.appendChild(style); 