</body>
<script src="../assets/js/jquery.js"></script>
<script>
    $(document).ready(function () {

        // Signup
        $('.--btn-signup').on('click', function (e) {
            e.preventDefault();
            let id_number = $('#id_number').val();
            let name = $('#name').val();
            let password = $('#password').val();
            let course = $('#course').val();

            $.ajax({
                url: '../handlers/signup.php',
                method: "post",
                data: {
                    'signup': true,
                    'id_number': id_number,
                    'name': name,
                    'password': password,
                    'course': course
                },
                dataType: 'json',
                success: function (response) {
                    if (response.error) {
                        alert(response.error)
                    } else {
                        alert(response.success)
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response)
                }
            })
        })

        // Login
        $('.--btn-login').on('click', function (e) {
            e.preventDefault();
            let login_id = $('#login_id').val();
            let login_password = $('#login_password').val();

            $.ajax({
                url: '../handlers/login.php',
                method: "post",
                data: {
                    'login': true,
                    'login_id': login_id,
                    'login_password': login_password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        alert(response.error)
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response)
                }
            })
        });

        // Time_in
        $('.--btn-time-in').on('click', function (e) {
            e.preventDefault();

            let id_number = $('#logs_id').val();
            let password = $('#logs_password').val();

            $.ajax({
                url: '../handlers/time_in.php',
                method: 'POST',
                data: {
                    'time_in': true,
                    'id_number': id_number,
                    'password': password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert(response.success);
                    } else {
                        alert(response.error);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });



        //Time_out
        $('.--btn-timeout').on('click', function (e) {
            e.preventDefault();

            let logs_id = $('#logs_id').val();
            let logs_password = $('#logs_password').val();

            $.ajax({
                url: '../handlers/time_out.php',
                method: "POST",
                data: {
                    time_out: true,
                    id_number: logs_id,
                    password: logs_password
                },
                dataType: 'json',
                success: function (response) {

                    if (response.success) {
                        alert(response.success);
                    }

                    if (response.error) {
                        alert(response.error);
                    }
                },
                error: function () {
                    alert("Something went wrong with Time Out.");
                }
            });
        });

        //Time_out
        $('.--btn-time-out').on('click', function (e) {
            e.preventDefault();

            let id_number = $('#logs_id').val();
            let password = $('#logs_password').val();

            $.ajax({
                url: '../handlers/time_out.php',
                method: 'POST',
                data: {
                    'time_out': true,
                    'id_number': id_number,
                    'password': password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert(response.success);
                    } else {
                        alert(response.error);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });



    });
</script>


</html>