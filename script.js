
     var i=0;
       var modal=document.getElementById("pettycash");
       var btn=document.getElementById("pettybtn");
       var span = document.getElementsByClassName("close")[0];
btn.onclick = function() {
           modal.style.display="block";
           span.onclick = function() {
  modal.style.display = "none";
           } 
}


function addField()
{ 
   var data = document.getElementById('tbl');
   var rowCount=data.rows.length+1;
   var row=document.createElement("tr");




   var td1 = document.createElement("td");
   var requester = document.createElement("input");
   requester.type="text";
   requester.placeholder="Requester";
   requester.style="width:200px";
   requester.name="req[]";
   requester.required="required";
    td1.appendChild(requester);
    row.appendChild(td1);

    var td2= document.createElement("td");
    var code = document.createElement("select");
    code.placeholder="Choose GL Code";
    code.style="width:150px";
    code.name="code[]";
	code.className="Glcode";
	code.required="required";
    td2.appendChild(code);
    row.appendChild(td2);

    var td3 = document.createElement("td");
    var description = document.createElement("input");
    description.type="text";
    description.placeholder="Description";
    description.style="width:300px; height:100px; margin-top:20px;";
    description.name="Desc[]";
	description.required="required";
    td3.appendChild(description);
    row.appendChild(td3);

    var td4= document.createElement("td");
    var currency = document.createElement("select");
    currency.placeholder="SYP";
    currency.style="width:100px";
    currency.name="curr[]";
	currency.className="currency";
	currency.required="required";
    td4.appendChild(currency);
    row.appendChild(td4);

    var td5 = document.createElement("td");
   var amount = document.createElement("input");
   amount.type="text";
   amount.placeholder="Amount";
   amount.style="width:120px;";
   amount.name="amount[]";
   amount.required="required";
    td5.appendChild(amount);
    row.appendChild(td5);
   

    var td6=document.createElement("td");
    var remove=document.createElement("button");
    remove.value="removefield(this)";
    remove.id="remove";
    remove.textContent="Remove";
    remove.setAttribute("onclick","removefield(this);");
    td6.appendChild(remove);
    row.appendChild(td6);
    data.append(row);
	
	glcodeid=document.getElementById("Glcode");
	code.innerHTML=glcodeid.innerHTML;
	currid=document.getElementById("Currency");
	currency.innerHTML=currid.innerHTML;
	/*$('.Glcode').empty();
	$('#Glcode option').clone().appendTo('.Glcode').last();
	$('.currency').empty();
	$('#Currency option').clone().appendTo('.currency').last();*/
}
         
function removefield(r)
{var n =r.parentNode.parentNode.rowIndex;

document.getElementById("tbl").deleteRow(n);

}


var modal1=document.getElementById("cashadv");
var btn1=document.getElementById("cashbtn");
var span1=document.getElementsByClassName("close1")[0];
btn1.onclick=function(){
    modal1.style.display="block";
    span1.onclick=function() {
        modal1.style.display="none";
    }
}

var modal2=document.getElementById("exprep");
var btn2=document.getElementById("expbtn");
var span2=document.getElementsByClassName("close2")[0];
btn2.onclick=function(){
    modal2.style.display="block";
    span2.onclick=function(){
        modal2.style.display = "none";
    }
}
var modal3=document.getElementById("beo");
var btn3=document.getElementById("beobtn");
var span3=document.getElementsByClassName("close3")[0];
btn3.onclick=function(){
    modal3.style.display="block";
    span3.onclick=function(){
        modal3.style.display = "none";
    }
}
var modal4=document.getElementById("IT");
var btn4=document.getElementById("ITbtn");
var span4=document.getElementsByClassName("close4")[0];
btn4.onclick=function(){
    modal4.style.display="block";
    span4.onclick=function(){
        modal4.style.display = "none";
    }
}
var modal5=document.getElementById("Eng");
var btn5=document.getElementById("Engbtn");
var span5=document.getElementsByClassName("close5")[0];
btn5.onclick=function(){
    modal5.style.display="block";
    span5.onclick=function(){
        modal5.style.display = "none";
    }
}
var modal6=document.getElementById("outgoingrecord");
var btn6=document.getElementById("recordbtn");
var span6=document.getElementsByClassName("close6")[0];
btn6.onclick=function(){
    modal6.style.display="block";
    span6.onclick=function(){
        modal6.style.display = "none";
    }
}
var modal7=document.getElementById("glitches");
var btn7=document.getElementById("glitchesbtn");
var span7=document.getElementsByClassName("close7")[0];
btn7.onclick=function(){
    modal7.style.display="block";
    span7.onclick=function(){
        modal7.style.display = "none";
    }
}

var modal8=document.getElementById("upgrade");
var btn8=document.getElementById("upgradebtn");
var span8=document.getElementsByClassName("close8")[0];
btn8.onclick=function(){
    modal8.style.display="block";
    span8.onclick=function(){
        modal8.style.display = "none";
    }
		   
}

var modal9=document.getElementById("taxi");
var btn9=document.getElementById("taxibtn");
var span9=document.getElementsByClassName("close9")[0];
btn9.onclick=function(){
    modal9.style.display="block";
    span9.onclick=function(){
        modal9.style.display = "none";
    }
		   
}
var modalpass=document.getElementById("password");
var btnpass=document.getElementById("passwordbtn");
var spanpass=document.getElementsByClassName("closepass")[0];
btnpass.onclick=function(){
    modalpass.style.display="block";
    spanpass.onclick=function(){
        modalpass.style.display = "none";
    }
}






function myFunction0() {
  var checkBox = document.getElementById("myCheck0");
  var text = document.getElementById("amount0");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction1() {
  var checkBox = document.getElementById("myCheck1");
  var text = document.getElementById("amount1");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction2() {
  var checkBox = document.getElementById("myCheck2");
  var text = document.getElementById("amount2");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction3() {
  var checkBox = document.getElementById("myCheck3");
  var text = document.getElementById("amount3");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction4() {
  var checkBox = document.getElementById("myCheck4");
  var text = document.getElementById("amount4");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction5() {
  var checkBox = document.getElementById("myCheck5");
  var text = document.getElementById("amount5");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction6() {
  var checkBox = document.getElementById("myCheck6");
  var text = document.getElementById("amount6");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction7() {
  var checkBox = document.getElementById("myCheck7");
  var text = document.getElementById("amount7");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function myFunction8() {
  var checkBox = document.getElementById("myCheck8");
  var text = document.getElementById("amount8");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}



let dropdown = $('#Glcode');

dropdown.empty();

dropdown.append('<option selected="true" disabled>Choose GLCode</option>');
dropdown.prop('selectedIndex', 0);
$.getJSON(glfile, function (data){

  $.each(data, function (key, entry) {
    dropdown.append($('<option></option>').attr('value', entry.GLCode).text(entry.GLCode));
  })
});
let dropdown2 = $('#Glcode2');

dropdown2.empty();

dropdown2.append('<option selected="true" disabled>Choose GLCode</option>');
dropdown2.prop('selectedIndex', 0);
$.getJSON("GLcode.json", function (data){

  $.each(data, function (key, entry) {
    dropdown2.append($('<option></option>').attr('value', entry.GLCode).text(entry.GLCode));
  })
});

function search(){
    var input=document.getElementById("mySearch");
    var filter = input.value.toUpperCase();
    var table=document.getElementById("myTable");
    var tbody=document.getElementById("tbody");
    var rows=tbody.getElementsByTagName("tr");
    
    for (i=0; i<rows.length; i++){
      var cells=rows[i].getElementsByTagName("td");
      var isHere=false;
      var display="none";
      for(j=0; j<cells.length; j++){
        var cell=cells[j].innerHTML.toUpperCase();
        if(cell){
          if (filter.length==0){
            display="";
    
          }
          else if (cell.indexOf(filter)>=0 || isHere){
            display="";
            isHere=true;
          }
          rows[i].style.display=display;
        }
      }   
    }
    
    }
	

	

