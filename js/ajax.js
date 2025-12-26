$(document).ready(function () {
	$(".ticket").click(function () {
		let seatId = this.id;
		$.ajax({
			type: "POST",
			url: "client/mark_cell",
			data: {
				seatId: seatId,
			},
			dataType: "html",
			success: function (result) {
				n1 = result.indexOf('id="');
				n2 = result.indexOf('" class');
				n = '#'+result.slice(n1+4,n2);
				console.log(n);
				$(n).removeClass('free').addClass('bought');
			},
		});
	});
});
