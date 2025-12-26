<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Оформление услуги</h2>
        <form action="Users/buyRoom" method="post" class="ms-auto me-auto" style="width:400px">
            <div class="">
               <input type="text" name="RoomID" value="<?php echo $room_id;  ?>" hidden >
            </div>
            <div class="mb-3">
                <label for="">Дата заселения</label>
                <input type="date" name="StartDate"  class="form-control">
            </div>
            <div class="mb-3">
                <label for="">Дата выселения</label>
                <input type="date" name="EndDate"  class="form-control">
            </div>
            <div class="d-flex">
                <button type="submit" class="btn btn-success">Заказать</button>
            </div>
        </form>
    </div>
    <div class="col-1"></div>
</div>