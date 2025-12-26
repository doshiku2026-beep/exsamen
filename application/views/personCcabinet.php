<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Личный кабинет</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Номер</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Дата начала</th>
                    <th>Дата конца</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($contracts as $row){
                    echo "
                    <tr>
                    <td>".$row['RoomNumber']."</td>
                    <td>".$row['NotesRoom']."</td>
                    <td>".$row['TotalAmount']."</td>
                    <td>".$row['StartDate']."</td>
                    <td>".$row['EndDate']."</td> </tr>
                    ";
                    }?>
                <tr>
                    
                </tr>
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>