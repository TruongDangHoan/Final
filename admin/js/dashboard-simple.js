// Simple Dashboard JavaScript - Fixed Version

document.addEventListener('DOMContentLoaded', function () {
    console.log('Dashboard loading...');

    // Initialize charts
    initCharts();

    // Add basic animations
    addAnimations();

    // Initialize event listeners
    initEventListeners();
});

function initEventListeners() {
    console.log('Initializing event listeners...');

    // Refresh button
    const refreshBtn = document.getElementById('refresh-dashboard');
    if (refreshBtn) {
        console.log('Refresh button found, adding event listener');
        refreshBtn.addEventListener('click', function (e) {
            e.preventDefault();
            console.log('Refresh button clicked');
            refreshDashboard();
        });
    } else {
        console.error('Refresh button not found');
    }

    // Export CSV button
    const exportCsvBtn = document.getElementById('export-csv');
    if (exportCsvBtn) {
        console.log('Export CSV button found, adding event listener');
        exportCsvBtn.addEventListener('click', function (e) {
            e.preventDefault();
            console.log('Export CSV button clicked');
            exportCSV();
        });
    } else {
        console.error('Export CSV button not found');
    }

    // Export PDF button
    const exportPdfBtn = document.getElementById('export-pdf');
    if (exportPdfBtn) {
        console.log('Export PDF button found, adding event listener');
        exportPdfBtn.addEventListener('click', function (e) {
            e.preventDefault();
            console.log('Export PDF button clicked');
            exportPDF();
        });
    } else {
        console.error('Export PDF button not found');
    }

    // Time range buttons
    const timeRangeBtns = document.querySelectorAll('.time-range-btn');
    if (timeRangeBtns.length > 0) {
        console.log('Time range buttons found:', timeRangeBtns.length);
        timeRangeBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                // Remove active class from all buttons
                timeRangeBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');

                console.log('Time range changed to:', this.dataset.range);

                // Show feedback to user
                showToast('Đã chuyển sang khoảng thời gian: ' + this.textContent, 'info');

                // Here you can add AJAX call to update charts
                updateChartsByTimeRange(this.dataset.range);
            });
        });
    } else {
        console.error('Time range buttons not found');
    }
}

// Toast management
let toastQueue = [];
let isShowingToast = false;

function showToast(message, type = 'info') {
    // Add to queue
    toastQueue.push({ message, type });

    // Show next toast if not currently showing
    if (!isShowingToast) {
        showNextToast();
    }
}

function showNextToast() {
    if (toastQueue.length === 0) {
        isShowingToast = false;
        return;
    }

    isShowingToast = true;
    const { message, type } = toastQueue.shift();

    // Create toast notification
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.innerHTML = `
        <div class="toast-content">
            <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'x-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;

    // Add to page
    document.body.appendChild(toast);

    // Show animation
    setTimeout(() => toast.classList.add('show'), 100);

    // Remove after 3 seconds and show next
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            if (document.body.contains(toast)) {
                document.body.removeChild(toast);
            }
            showNextToast();
        }, 300);
    }, 3000);
}

function updateChartsByTimeRange(range) {
    console.log('Updating charts for time range:', range);

    // Show loading state
    // showToast('Đang cập nhật dữ liệu...', 'info');

    // Create form data
    const formData = new FormData();
    formData.append('range', range);

    // Make AJAX request
    fetch('ajax/update_charts.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Chart data updated:', data);

                // Update charts with new data
                updateCharts(data);

                // Update statistics
                updateStatistics(data.statistics, data.revenue);

                showToast('Dữ liệu đã được cập nhật thành công!', 'success');
            } else {
                console.error('Error updating charts:', data.error);
                showToast('Lỗi khi cập nhật dữ liệu: ' + data.error, 'error');
            }
        })
        .catch(error => {
            console.error('AJAX error:', error);
            showToast('Lỗi kết nối khi cập nhật dữ liệu', 'error');
        });
}

function updateCharts(data) {
    // Update revenue chart if it exists
    const revenueChart = Chart.getChart('revenueChart');
    if (revenueChart && data.data.labels) {
        revenueChart.data.labels = data.data.labels;
        revenueChart.data.datasets[0].data = data.data.revenue;
        revenueChart.data.datasets[1].data = data.data.orders;
        revenueChart.update();
    }

    // Update orders chart if it exists
    const ordersChart = Chart.getChart('ordersChart');
    if (ordersChart && data.data.labels) {
        ordersChart.data.labels = data.data.labels;
        ordersChart.data.datasets[0].data = data.data.orders;
        ordersChart.update();
    }

    // Update timeline chart if it exists
    const timelineChart = Chart.getChart('timelineChart');
    if (timelineChart && data.data.labels) {
        timelineChart.data.labels = data.data.labels;
        timelineChart.data.datasets[0].data = data.data.orders;
        timelineChart.data.datasets[1].data = data.data.revenue;
        timelineChart.update();
    }
}

function updateStatistics(statistics, revenue) {
    // Update statistics numbers with animation
    const elements = {
        'total-products': statistics.total_products,
        'total-users': statistics.total_users,
        'total-orders': statistics.total_orders,
        'pending-orders': statistics.pending_orders,
        'out-of-stock': statistics.out_of_stock
    };

    Object.keys(elements).forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            animateNumber(element, elements[id]);
        }
    });

    // Update revenue displays
    const monthlyRevenue = revenue.monthly_pending + revenue.monthly_completed;
    const totalRevenue = revenue.total_pending + revenue.total_completed;

    const monthlyElement = document.getElementById('monthly-revenue');
    if (monthlyElement) {
        animateNumber(monthlyElement, monthlyRevenue);
    }
}

function initCharts() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        console.log('Creating revenue chart...');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: window.chartData?.monthlyLabels || ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{
                    label: 'Doanh Thu (VNĐ)',
                    data: window.chartData?.monthlyRevenue || [0, 0, 0, 0, 0, 0, 9346000, 0, 0, 0, 0, 0],
                    borderColor: '#00d4ff',
                    backgroundColor: 'rgba(0, 212, 255, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }, {
                    label: 'Số Đơn Hàng',
                    data: window.chartData?.monthlyOrders || [0, 0, 0, 0, 0, 0, 14, 0, 0, 0, 0, 0],
                    borderColor: '#ff0080',
                    backgroundColor: 'rgba(255, 0, 128, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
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
                        display: true,
                        labels: {
                            color: '#ffffff'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
                        callbacks: {
                            label: function (context) {
                                if (context.datasetIndex === 0) {
                                    return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                                } else {
                                    return 'Đơn hàng: ' + context.parsed.y;
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0',
                            callback: function (value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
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
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        console.log('Creating category chart...');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: window.chartData?.categoryLabels || ['Hoodie', 'T-shirt', 'Shorts', 'Trousers'],
                datasets: [{
                    data: window.chartData?.categoryCounts || [4, 2, 3, 3],
                    backgroundColor: [
                        '#00d4ff',
                        '#ff0080',
                        '#00ff88',
                        '#ff6b35'
                    ],
                    borderWidth: 2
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
                            padding: 15
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff'
                    }
                }
            }
        });
    }

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart');
    if (ordersCtx) {
        console.log('Creating orders chart...');
        new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: window.chartData?.monthlyLabels || ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{
                    label: 'Đơn Hàng',
                    data: window.chartData?.monthlyOrders || [0, 0, 0, 0, 0, 0, 14, 0, 0, 0, 0, 0],
                    backgroundColor: '#ff0080',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#ff0080',
                        bodyColor: '#ffffff'
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0',
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Status Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        console.log('Creating status chart...');
        const orderStatus = window.chartData?.orderStatus || { pending: 13, completed: 3, shipping: 1 };
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['Chờ xử lý', 'Đã hoàn thành', 'Đang vận chuyển'],
                datasets: [{
                    data: [orderStatus.pending, orderStatus.completed, orderStatus.shipping],
                    backgroundColor: [
                        '#ff6b35',
                        '#00ff88',
                        '#00d4ff'
                    ],
                    borderWidth: 2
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
                            padding: 15
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff'
                    }
                }
            }
        });
    }

    // Timeline Chart
    const timelineCtx = document.getElementById('timelineChart');
    if (timelineCtx) {
        console.log('Creating timeline chart...');

        // Generate sample data for 7 days
        const dates = [];
        const orders = [];
        const revenue = [];

        for (let i = 6; i >= 0; i--) {
            const date = new Date();
            date.setDate(date.getDate() - i);
            dates.push(date.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit' }));
            orders.push(Math.floor(Math.random() * 5) + 1);
            revenue.push(Math.floor(Math.random() * 1000000) + 500000);
        }

        new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Đơn hàng',
                    data: orders,
                    borderColor: '#ff0080',
                    backgroundColor: 'rgba(255, 0, 128, 0.1)',
                    borderWidth: 2,
                    yAxisID: 'y'
                }, {
                    label: 'Doanh thu (VNĐ)',
                    data: revenue,
                    borderColor: '#00d4ff',
                    backgroundColor: 'rgba(0, 212, 255, 0.1)',
                    borderWidth: 2,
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
                            color: '#ffffff'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#00d4ff',
                        bodyColor: '#ffffff',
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
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#a0a0a0'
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
                            callback: function (value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });
    }
}

function addAnimations() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card, .chart-container');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';

        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add number animation
    const numbers = document.querySelectorAll('.h2, .mini-stat-number');
    numbers.forEach(number => {
        const finalValue = parseInt(number.textContent.replace(/[^\d]/g, ''));
        if (!isNaN(finalValue)) {
            animateNumber(number, finalValue);
        }
    });
}

function animateNumber(element, finalValue) {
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

// Simple refresh function
function refreshDashboard() {
    console.log('Refreshing dashboard...');
    location.reload();
}

// Export functions
function exportCSV() {
    console.log('Exporting CSV...');
    showToast('Đang xuất file CSV...', 'info');

    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'ajax/export_dashboard.php';
    form.target = '_blank';

    const formatInput = document.createElement('input');
    formatInput.type = 'hidden';
    formatInput.name = 'format';
    formatInput.value = 'csv';

    const timeRangeInput = document.createElement('input');
    timeRangeInput.type = 'hidden';
    timeRangeInput.name = 'time_range';
    timeRangeInput.value = getCurrentTimeRange();

    form.appendChild(formatInput);
    form.appendChild(timeRangeInput);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);

    setTimeout(() => {
        showToast('File CSV đã được xuất thành công!', 'success');
    }, 1000);
}

function exportPDF() {
    console.log('Exporting PDF...');
    showToast('Đang xuất file PDF...', 'info');

    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'ajax/export_dashboard.php';
    form.target = '_blank';

    const formatInput = document.createElement('input');
    formatInput.type = 'hidden';
    formatInput.name = 'format';
    formatInput.value = 'pdf';

    const timeRangeInput = document.createElement('input');
    timeRangeInput.type = 'hidden';
    timeRangeInput.name = 'time_range';
    timeRangeInput.value = getCurrentTimeRange();

    form.appendChild(formatInput);
    form.appendChild(timeRangeInput);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);

    setTimeout(() => {
        showToast('File PDF đã được xuất thành công!', 'success');
    }, 1000);
}

// Helper function to get current time range
function getCurrentTimeRange() {
    const activeBtn = document.querySelector('.time-range-btn.active');
    return activeBtn ? activeBtn.dataset.range : 'all';
} 