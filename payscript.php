
<?php
$apikey="rzp_test_Sc8LAzggVLG3T8";
?>
<form action="https://www.example.com/payment/success/" method="post">
<script 
src="https://checkout.razorpay.com/v1/checkout.js"
data-key="<?php echo $apikey;?>"
data-amount="<?php echo $_POST['amount']*100;?> "
data-currency="INR"
data-order_id=""
data-buttontext="pay with razorpay"
data-name="Bake Paradise"
data-description="Cake Bakery"
data-image="https://bakeparadise.rf.gd/img/logg.png" 
data-prefill.name=""
data-prefill.email=""
data-theme.color="#F37254"
></script>
<input type="hidden"  custom="Hidden Element" name="hidden">
</form>