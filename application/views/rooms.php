<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Комнаты</h2>

        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach($rooms as $row){
                echo '<div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Комната №'.$row['RoomNumber'].'</h5>
                        <p class="card-text">'.$row['NotesRoom'].'</p>
                        <p class="card-text">'.$row['DailyRate'].' рублей</p>
                        <a href="Users/buypage/'.$row['RoomID'].'" class="btn btn-primary">Приобрести</a>
                    </div>
                </div>
            </div>';
            } ?>
        </div>
    </div>
    <div class="col-1"></div>
</div>