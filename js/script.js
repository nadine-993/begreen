document.getElementById("details").style.display="block";
document.getElementsByClassName("close x")[0].onclick = function closespan() {
	document.getElementById("details").style.display = "none";
};
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    // close modal here
	document.getElementById("details").style.display = "none";
  }
})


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
	

	

