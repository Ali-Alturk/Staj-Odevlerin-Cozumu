<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Student App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/framework7@5/css/framework7.bundle.min.css">
</head>
<body>
    <div id="app">
        <div class="view view-main" id="main-view"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/framework7@5/js/framework7.bundle.min.js"></script>
    <script>
        // Framework7 app initialization will go here
        var app = new Framework7({
            root: '#app',
            name: 'Student App',
            id: 'com.yourcompany.studentapp',
            // ...
        });

        // تهيئة main View
        var mainView = app.views.create('#main-view', {
        url: '/'
        });

        // هذا السطر يمكن حذفه لأنه تم تهيئة الـ router تلقائيًا
        // mainView.router.navigate('/students/');

        // Use Framework7's router to load the student list page
        app.views.main.router.navigate('/students/');

        // Function to load the student list page
        app.router.on('routeChange', function (route) {
            if (route.url === '/students/') {
                loadStudentList();
            }
        });

        // The main function to fetch data and build the list
        function loadStudentList(page = 1, sortBy = 'sid', sortOrder = 'asc', search = '') {
            var $$ = Dom7;
            app.request.json(`/api/students?page=${page}&sort_by=${sortBy}&sort_order=${sortOrder}&search=${search}`, function (data) {
                var students = data.data;
                var html = `
                    <div class="page-content">
                        <div class="block-title">Student List</div>
                        <div class="list media-list">
                            <ul>
                                <li class="item-content">
                                    <div class="item-inner">
                                        <div class="item-title-row">
                                            <div class="item-title">No</div>
                                            <div class="item-after">Ad</div>
                                        </div>
                                    </div>
                                </li>
                                ${students.map(student => `
                                    <li class="item-content">
                                        <div class="item-inner">
                                            <div class="item-title-row">
                                                <div class="item-title">${student.sid}</div>
                                                <div class="item-after">${student.fname}</div>
                                            </div>
                                            <div class="item-subtitle">${student.lname}, ${student.birthplace}</div>
                                            <div class="item-text">${student.birthDate}</div>
                                        </div>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>
                `;

                $$('.view-main').html(html);
            });
        }
    </script>
</body>
</html>