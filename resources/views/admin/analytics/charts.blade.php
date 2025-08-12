@extends('layouts.admin')

@section('title', 'Biểu Đồ Thống Kê')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-chart-line me-2"></i>Biểu Đồ Thống Kê</h4>
                <div class="fs-6">Phân tích dữ liệu kinh doanh và hiệu suất bán hàng</div>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Thống kê tổng quan -->
    <div class="col-12">
        <div class="row g-2">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="fs-3 fw-bold text-primary">{{ number_format($stats['total_revenue']) }}đ</div>
                        <div class="fw-semibold">Tổng Doanh Thu</div>
                        <div class="text-success small mt-1">
                            <i class="fas fa-arrow-up"></i> 
                            {{ number_format($revenueGrowth, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="fs-3 fw-bold text-info">{{ $stats['total_orders'] ?? 0 }}</div>
                        <div class="fw-semibold">Tổng Đơn Hàng</div>
                        <div class="text-success small mt-1">
                            <i class="fas fa-arrow-up"></i> 
                            +12.5%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="fs-3 fw-bold text-success">{{ $stats['total_customers'] }}</div>
                        <div class="fw-semibold">Khách Hàng</div>
                        <div class="text-success small mt-1">
                            <i class="fas fa-arrow-up"></i> 
                            +15.3%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="fs-3 fw-bold text-warning">{{ $stats['total_books'] }}</div>
                        <div class="fw-semibold">Sách Trong Kho</div>
                        <div class="text-success small mt-1">
                            <i class="fas fa-arrow-up"></i> 
                            +8.2%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ doanh thu -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-chart-bar me-2"></i>Biểu Đồ Doanh Thu Theo Tuần Trong Tháng
                </div>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary active" onclick="changeChartPeriod('week')">Tuần</button>
                    <button class="btn btn-outline-primary" onclick="changeChartPeriod('month')">Tháng</button>
                    <button class="btn btn-outline-primary" onclick="changeChartPeriod('year')">Năm</button>
                </div>
            </div>
            <div class="card-body">
                @if(count($monthlyStats) > 0 && array_sum(array_column($monthlyStats, 'revenue')) > 0)
                    <div style="height: 400px; position: relative;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-chart-bar fa-3x mb-3"></i>
                        <h5>Chưa có dữ liệu biểu đồ</h5>
                        <p>Dữ liệu sẽ xuất hiện khi có đơn hàng và doanh thu</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Biểu đồ tròn phân bố trạng thái đơn hàng -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-chart-pie me-2"></i>Phân Bố Trạng Thái Đơn Hàng
            </div>
            <div class="card-body">
                @if(($stats['pending_orders'] + ($stats['confirmed'] ?? 0) + ($stats['shipped'] ?? 0) + $stats['completed_orders'] + ($stats['cancelled'] ?? 0)) > 0)
                    <div style="height: 300px; position: relative;">
                        <canvas id="orderStatusChart"></canvas>
                    </div>
                    <div class="status-legend mt-3">
                        <h6 class="fw-bold mb-3">Thống kê chi tiết:</h6>
                        <div class="legend-item d-flex align-items-center mb-2">
                            <div class="legend-color bg-warning me-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                            <span class="flex-grow-1">Chờ xác nhận</span>
                            <span class="fw-bold text-warning">{{ $stats['pending_orders'] }}</span>
                        </div>
                        <div class="legend-item d-flex align-items-center mb-2">
                            <div class="legend-color bg-info me-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                            <span class="flex-grow-1">Đã xác nhận</span>
                            <span class="fw-bold text-info">{{ $stats['confirmed'] ?? 0 }}</span>
                        </div>
                        <div class="legend-item d-flex align-items-center mb-2">
                            <div class="legend-color bg-primary me-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                            <span class="flex-grow-1">Đã gửi hàng</span>
                            <span class="fw-bold text-primary">{{ $stats['shipped'] ?? 0 }}</span>
                        </div>
                        <div class="legend-item d-flex align-items-center mb-2">
                            <div class="legend-color bg-success me-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                            <span class="flex-grow-1">Hoàn thành</span>
                            <span class="fw-bold text-success">{{ $stats['completed_orders'] }}</span>
                        </div>
                        <div class="legend-item d-flex align-items-center mb-2">
                            <div class="legend-color bg-danger me-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                            <span class="flex-grow-1">Đã hủy</span>
                            <span class="fw-bold text-danger">{{ $stats['cancelled'] ?? 0 }}</span>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-chart-pie fa-3x mb-3"></i>
                        <h5>Chưa có dữ liệu</h5>
                        <p>Biểu đồ sẽ hiển thị khi có đơn hàng</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Biểu đồ sách bán chạy -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-fire me-2"></i>Top Sách Bán Chạy
            </div>
            <div class="card-body">
                @if($bestSellingBooks->count() > 0)
                    <div style="height: 300px; position: relative;">
                        <canvas id="topBooksChart"></canvas>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-book fa-3x mb-3"></i>
                        <h5>Chưa có dữ liệu sách bán chạy</h5>
                        <p>Dữ liệu sẽ xuất hiện khi có đơn hàng</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Biểu đồ doanh thu theo danh mục -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-tags me-2"></i>Doanh Thu Theo Danh Mục
            </div>
            <div class="card-body">
                @if(isset($categoryStats) && count($categoryStats) > 0)
                    <div style="height: 300px; position: relative;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-tags fa-3x mb-3"></i>
                        <h5>Chưa có dữ liệu danh mục</h5>
                        <p>Dữ liệu sẽ xuất hiện khi có đơn hàng</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
    }

    .fs-3 {
        font-size: 1.875rem;
    }

    .fw-bold {
        font-weight: 700;
    }

    .fw-semibold {
        font-weight: 600;
    }

    .text-primary {
        color: #3b82f6 !important;
    }

    .text-info {
        color: #06b6d4 !important;
    }

    .text-success {
        color: #10b981 !important;
    }

    .text-warning {
        color: #f59e0b !important;
    }

    .small {
        font-size: 0.875rem;
    }

    .status-legend {
        font-size: 0.9rem;
    }

    .legend-item {
        padding: 0.5rem 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .legend-item:last-child {
        border-bottom: none;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    @media (max-width: 768px) {
        .col-md-6 {
            margin-bottom: 1rem;
        }

        #revenueChart,
        #orderStatusChart,
        #topBooksChart,
        #categoryChart {
            height: 250px !important;
        }

        .status-legend {
            font-size: 0.85rem;
        }

        .legend-item {
            padding: 0.25rem 0;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Biểu đồ doanh thu
    @if(count($monthlyStats) > 0 && array_sum(array_column($monthlyStats, 'revenue')) > 0)
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revenueData = {
            labels: @json(array_column($monthlyStats, 'month')),
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: @json(array_column($monthlyStats, 'revenue')),
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: 'rgba(99, 102, 241, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        };
        
        const revenueConfig = {
            type: 'line',
            data: revenueData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 30,
                            minRotation: 30,
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return (value / 1000000).toFixed(1) + 'Mđ';
                                } else if (value >= 1000) {
                                    return (value / 1000).toFixed(0) + 'Kđ';
                                }
                                return value + 'đ';
                            },
                            maxTicksLimit: 6
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 4,
                        hoverRadius: 6
                    },
                    line: {
                        tension: 0.3
                    }
                }
            }
        };
        
        new Chart(revenueCtx, revenueConfig);
    }
    @endif

    // Biểu đồ tròn phân bố trạng thái đơn hàng
    @if(($stats['pending_orders'] + ($stats['confirmed'] ?? 0) + ($stats['shipped'] ?? 0) + $stats['completed_orders'] + ($stats['cancelled'] ?? 0)) > 0)
    const orderStatusCtx = document.getElementById('orderStatusChart');
    if (orderStatusCtx) {
        const orderStatusData = {
            labels: ['Chờ xác nhận', 'Đã xác nhận', 'Đã gửi hàng', 'Hoàn thành', 'Đã hủy'],
            datasets: [{
                data: [
                    {{ $stats['pending_orders'] }},
                    {{ $stats['confirmed'] ?? 0 }},
                    {{ $stats['shipped'] ?? 0 }},
                    {{ $stats['completed_orders'] }},
                    {{ $stats['cancelled'] ?? 0 }}
                ],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8', 
                    '#007bff',
                    '#28a745',
                    '#dc3545'
                ],
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 4
            }]
        };
        
        const orderStatusConfig = {
            type: 'doughnut',
            data: orderStatusData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} đơn (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        };
        
        new Chart(orderStatusCtx, orderStatusConfig);
    }
    @endif

    // Biểu đồ sách bán chạy
    @if($bestSellingBooks->count() > 0)
    const topBooksCtx = document.getElementById('topBooksChart');
    if (topBooksCtx) {
        const topBooksData = {
            labels: @json($bestSellingBooks->pluck('book_title')->take(5)),
            datasets: [{
                label: 'Số lượng bán',
                data: @json($bestSellingBooks->pluck('total_sold')->take(5)),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        };
        
        const topBooksConfig = {
            type: 'bar',
            data: topBooksData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        };
        
        new Chart(topBooksCtx, topBooksConfig);
    }
    @endif

    // Biểu đồ doanh thu theo danh mục
    @if(isset($categoryStats) && count($categoryStats) > 0)
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const categoryData = {
            labels: @json(array_column($categoryStats, 'name')),
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: @json(array_column($categoryStats, 'revenue')),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        };
        
        const categoryConfig = {
            type: 'bar',
            data: categoryData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return (value / 1000000).toFixed(1) + 'Mđ';
                                } else if (value >= 1000) {
                                    return (value / 1000).toFixed(0) + 'Kđ';
                                }
                                return value + 'đ';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        };
        
        new Chart(categoryCtx, categoryConfig);
    }
    @endif
});

function changeChartPeriod(period) {
    // Cập nhật trạng thái active cho các nút
    document.querySelectorAll('.btn-group-sm .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Ở đây có thể thêm logic để load dữ liệu theo period
    // Ví dụ: gọi API để lấy dữ liệu theo tuần/tháng/năm
    console.log('Changing chart period to:', period);
}
</script>
@endsection 