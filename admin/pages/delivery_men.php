<h2>Delivery Men Management</h2>

<div class="mb-4 border p-3 rounded bg-light">
    <h4 id="formTitle">Add New Delivery Man</h4>
    <form id="deliveryManForm" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id">
        
        <div class="form-group mb-2">
            <label>Name</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Phone</label>
            <input type="text" name="phone" id="phone" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Photo</label>
            <input type="file" name="photo" id="photo" class="form-control">
            <img id="previewPhoto" src="uploads/default.jpg" width="80" class="mt-2 d-none">
        </div>

        <button type="submit" class="btn btn-success">Add</button>
        <button type="reset" class="btn btn-secondary" id="cancelBtn" style="display:none;">Cancel</button>
    </form>
</div>

<h4>Delivery Men List</h4>
<table class="table table-bordered" id="deliveryMenTable">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Photo</th><th>Actions</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function fetchDeliveryMen(){
    $.post("delivery_men_ajax.php", {action:"fetch"}, function(data){
        $("#deliveryMenTable tbody").html(data);
    });
}
fetchDeliveryMen();

$("#deliveryManForm").on("submit", function(e){
    e.preventDefault();
    $.ajax({
        url: "delivery_men_ajax.php",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(res){
            alert(res);
            $("#deliveryManForm")[0].reset();
            $("#id").val('');
            $("#formTitle").text("Add New Delivery Man");
            $("#cancelBtn").hide();
            $("#previewPhoto").addClass("d-none");
            fetchDeliveryMen();
        }
    });
});

function editDeliveryMan(id){
    $.post("delivery_men_ajax.php", {action:"edit", id:id}, function(data){
        let dm = JSON.parse(data);
        $("#id").val(dm.id);
        $("#name").val(dm.name);
        $("#phone").val(dm.phone);
        $("#email").val(dm.email);
        $("#password").val('');
        $("#previewPhoto").attr("src","uploads/"+dm.photo).removeClass("d-none");
        $("#formTitle").text("Edit Delivery Man");
        $("#cancelBtn").show();
    });
}

function deleteDeliveryMan(id){
    if(confirm("Are you sure?")){
        $.post("delivery_men_ajax.php", {action:"delete", id:id}, function(res){
            alert(res);
            fetchDeliveryMen();
        });
    }
}

$("#cancelBtn").on("click", function(){
    $("#id").val('');
    $("#formTitle").text("Add New Delivery Man");
    $(this).hide();
    $("#previewPhoto").addClass("d-none");
});
</script>
