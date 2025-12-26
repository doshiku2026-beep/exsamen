<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Бухгалтер-панель</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Имя</th>
                    <th>Фмилия</th>
                    <th>Отчество</th>
                    <th>Email</th>
                    <th>№ комната</th>
                    <th>День-заселения</th>
                    <th>День-выселения</th>
                    <th>Стоимость</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $summa = 0;
                foreach($сontracts as $row) {
                     $summa += $row['TotalAmount'];
                    echo '
                    <tr>
                    <td>'.$row['UserID']. '</td>
                    <td>'.$row['FirstName'].'</td>
                    <td>'.$row['LastName'].'</td>
                    <td>'.$row['MiddleName'].'</td>
                    <td>'.$row['Email'].'</td>
                    <td>'.$row['RoomNumber'].'</td>
                    <td>'.$row['StartDate'].'</td>
                    <td>'.$row['EndDate'].'</td>
                    <td>'.$row['TotalAmount'].' руб</td>
                </tr>
                    ';;
                }?>
                
                <tr>
                    <th>Итого:</th>
                    <th><?=$summa ?> руб</th>
                </tr>
                
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>