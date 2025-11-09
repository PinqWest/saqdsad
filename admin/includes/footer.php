<?php
// footer.php
?>
        </div> <!-- Закрывающий тег для main-content -->

        <!-- Logout Modal -->
        <div class="modal" id="logoutModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Готовы выйти?</h3>
                </div>
                <div class="modal-body">
                    <p>Выберите "Выйти", если вы готовы завершить текущий сеанс.</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" id="cancelLogout">Отмена</button>
                    <a href="logout.php" class="btn btn-primary">Выйти</a>
                </div>
            </div>
        </div>

        <script>
            // Мобильное меню
            document.getElementById('mobileMenuToggle').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('active');
            });

            // Выпадающее меню пользователя
            document.getElementById('userAvatar').addEventListener('click', function() {
                document.getElementById('userDropdown').classList.toggle('show');
            });

            // Модальное окно выхода
            document.getElementById('logoutButton').addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('logoutModal').classList.add('show');
            });

            document.getElementById('cancelLogout').addEventListener('click', function() {
                document.getElementById('logoutModal').classList.remove('show');
            });

            // Закрытие модального окна при клике вне его
            window.addEventListener('click', function(e) {
                if (e.target === document.getElementById('logoutModal')) {
                    document.getElementById('logoutModal').classList.remove('show');
                }
                
                if (!e.target.closest('.user-menu') && !e.target.closest('.dropdown-menu')) {
                    document.getElementById('userDropdown').classList.remove('show');
                }
            });

            // Инициализация графиков
            document.addEventListener('DOMContentLoaded', function() {
                // График статусов заказов
                var ctx = document.getElementById('orderStatusChart').getContext('2d');
                var orderStatusChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Завершено', 'В обработке', 'Ожидает', 'Отменено'],
                        datasets: [{
                            data: [
                                <?= pdo()->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn() ?>,
                                <?= pdo()->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn() ?>,
                                <?= pdo()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn() ?>,
                                <?= pdo()->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn() ?>
                            ],
                            backgroundColor: [
                                '#4ade80',
                                '#fbbf24',
                                '#60a5fa',
                                '#f87171'
                            ],
                            hoverBackgroundColor: [
                                '#22c55e',
                                '#f59e0b',
                                '#3b82f6',
                                '#ef4444'
                            ],
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                        },
                        cutout: '70%',
                    },
                });
            });
        </script>
    </body>
</html>