<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Админ-панель</h2>

        <h3>Клиенты</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Имя</th>
                    <th>Фмилия</th>
                    <th>Отчество</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($guests as $row){
                   echo  "
                    <tr>
                    <td>".$row['UserID']."</td>
                    <td>".$row['FirstName']."</td>
                    <td>".$row['LastName']."</td>
                    <td>".$row['MiddleName']."</td>
                    <td>".$row['Email']."</td>
                </tr>
                    ";
                }?>
                
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>