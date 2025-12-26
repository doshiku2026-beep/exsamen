<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Регистрация</h2>
        <form action="main/reg" method="post">
            <div class="mb-3">
                <label for="">Фамилия</label>
                <input type="text" name="LastName" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Имя</label>
                <input type="text" name="FirstName" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Отчество</label>
                <input type="text" name="MiddleName" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Номер паспорта</label>
                <input type="text" name="PassportNumber" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Где выдали паспорт</label>
                <input type="text" name="PassportIssuedBy" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Дата выдачи</label>
                <input type="text" name="PassportIssueDate" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Дата рождения</label>
                <input type="date" name="BirthDate" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Пол</label>
                <input type="text" name="Gender" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Гражданство</label>
                <input type="text" name="Citizenship" class="form-control">
            </div>
             <div class="mb-3">
                <label for="">Номер телефона</label>
                <input type="text" name="PhoneNumber" class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Email</label>
                <input type="email" name="Email" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
    </div>
    <div class="col-1"></div>
</div>