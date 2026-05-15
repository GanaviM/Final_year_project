var r_num=/^[0-9]+$/;
var r_alp=/^[a-zA-Z]+$/;
var r_alpnum=/^[a-zA-Z0-9]+$/;

var r_numm=/[0-9]+/;

var r_un=/^([a-zA-Z0-9]{2,10})$/;
var r_pw=/^([a-zA-Z0-9._]{2,10})$/;

var r_regno=/^([A-Z]{2})([0-9]{2})([A-Z]{2})([0-9]{4})$/;
var r_usrnam=/^([a-zA-Z]{2,10})$/;

var r_fna=/^([a-z-A-Z]{2,10})$/;
var r_em= /^([a-z0-9_\-\.])+\@([a-z0-9_\-\.])+\.([a-z]{2,4})$/i;
var r_mo = /^(\+91-|\+91|91|0)?\d{10}$/;
var r_lic=/^([A-Z]{2})([0-9]{2})([A-Z]{1})([0-9]{11})$/;

var r_ad=/^([a-zA-Z0-9.,_- ]{5,300})$/;

var r_rn=/^\S+([a-zA-Z0-9 ]{2,40})\S+$/;

/*************Book Car *************/

function bk_car()
{
	document.getElementById('bdate').style.backgroundColor="white";
	document.getElementById('tdays').style.backgroundColor="white";
	
	var bdt=document.getElementById('bdate').value;
	var tdt=document.getElementById('tdays').value;
	
	if(bdt=="")
	{
		document.getElementById('bdate').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('bdate').focus();
		return false;
	}
	else if(tdt>0)
	{
		document.getElementById('tdt').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('tdt').focus();
		return false;
	}
	else
	{
		return true;
	}
	
}




/*********Change Password********/
function chnpwd()
{
	var cpw=document.getElementById('cpwd').value;
	var npw=document.getElementById('npwd').value;
	var rpw=document.getElementById('rpwd').value;
	
	if(!cpw.match(r_pw))
	{
		document.getElementById('msg').innerHTML="Enter Proper Password  cpw";
		document.getElementById('cpwd').focus();
		return false;
	}
	else if(!npw.match(r_pw))
	{
		document.getElementById('msg').innerHTML="Enter Proper Password  npw";
		document.getElementById('npwd').focus();
		return false;
	}
	else if(npw!=rpw)
	{
		document.getElementById('msg').innerHTML="Retype Password Mismatch ";
		document.getElementById('rpwd').focus();
		return false;
	}
	else
	{
		return true;
	}
}

/********************* Add Reource *********************/

function add_resrc()
{
	document.getElementById('bname').style.backgroundColor="white";
	document.getElementById('mname').style.backgroundColor="white";
	document.getElementById('rno').style.backgroundColor="white";
	document.getElementById('ramn').style.backgroundColor="white";
	document.getElementById('abt').style.backgroundColor="white";
	document.getElementById('pic').style.backgroundColor="white";
	document.getElementById('avl').style.display="none";
	
	var bn=document.getElementById('bname').value;
	var mn=document.getElementById('mname').value;
	var rno=document.getElementById('rno').value;
	var ramn=document.getElementById('ramn').value;
	var abt=document.getElementById('abt').value;
	
	var ppic=document.getElementById('pic').value;
	var ext = ppic.substring(ppic.lastIndexOf('.') + 1);
	
	if(bn=="")
	{
		document.getElementById('bname').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('bname').focus();
		return false;
	}
	else if(mn=="" || !mn.match(r_rn))
	{
		document.getElementById('mname').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('mname').focus();
		return false;
	}
	else if(!rno.match(r_regno))
	{
		document.getElementById('rno').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('rno').focus();
		return false;
	}
	else if(document.getElementById('avaly').checked== false && document.getElementById('avaln').checked== false)
	{
		document.addrsr.aval[0].focus();
		document.getElementById('avl').style.display="block";
		return false;
	}
	else if(ext != "jpg" && ext != "JPG")
	{
		document.getElementById('pic').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('pic').focus();
		return false;
	}
	else if(!ramn.match(r_numm))
	{
		document.getElementById('ramn').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('ramn').focus();
		return false;
	}
	else if(abt=="")
	{
		document.getElementById('abt').style.backgroundColor="rgba(251,29,29,0.7)";
		document.getElementById('abt').focus();
		return false;
	}
	else
	{
		return true;
	}
}



/***********************User Login******************/

function usr_login_val()
{
	document.getElementById('uun_msg').innerHTML="";
	document.getElementById('upw_msg').innerHTML="";
	
	var em=document.getElementById('email').value;
	var upwd=document.getElementById('pwd').value;
	
	if(!em.match(r_em))
	{
		document.getElementById('uun_msg').innerHTML="*";
		document.getElementById('email').focus();
		return false;
	}
	else if(!upwd.match(r_pw))
	{
		document.getElementById('upw_msg').innerHTML="*";
		document.getElementById('pwd').focus();
		return false;
	}
	else
	{
		return true;	
	}
		
}


/*************** User Register****************/

function reg_val()
{
	document.getElementById('xun_msg').innerHTML="";
	document.getElementById('xge_msg').innerHTML="";
	document.getElementById('xmo_msg').innerHTML="";
	document.getElementById('xem_msg').innerHTML="";
	document.getElementById('xpw_msg').innerHTML="";
	document.getElementById('xrp_msg').innerHTML="";
	document.getElementById('xci_msg').innerHTML="";
	document.getElementById('xad_msg').innerHTML="";
	document.getElementById('xpi_msg').innerHTML="";
	document.getElementById('xpr_msg').innerHTML="";
	document.getElementById('xlin_msg').innerHTML="";
	
	var xname=document.getElementById('uname').value;
	var xmob=document.getElementById('mobile').value;
	var xema=document.getElementById('email').value;
	var xpwd=document.getElementById('pwd').value;
	var xrpw=document.getElementById('rpwd').value;
	var xcit=document.getElementById('city').value;
	var xadr=document.getElementById('addr').value;
	
	var fup = document.getElementById('pic');
	var fileName = fup.value;
	var ext = fileName.substring(fileName.lastIndexOf('.') + 1);
	
	var pup = document.getElementById('prf');
	var pfileName = pup.value;
	var pext = pfileName.substring(pfileName.lastIndexOf('.') + 1);
	
	var lin = document.getElementById('lin');
	var plnname = lin.value;
	var lext = plnname.substring(plnname.lastIndexOf('.') + 1);
	
	if(!xname.match(r_un))
	{
		document.getElementById('xun_msg').innerHTML="*";
		document.getElementById('uname').focus();
		return false;
	}
	else if(document.client_reg.gen[0].checked==false && document.client_reg.gen[1].checked==false)
	{
		document.getElementById('xge_msg').innerHTML="*";
		document.client_reg.gen[0].focus();
		return false;
	}
	else if(!xmob.match(r_mo))
	{
		document.getElementById('xmo_msg').innerHTML="*";
		document.getElementById('mobile').focus();
		return false;
	}
	else if(!xema.match(r_em))
	{
		document.getElementById('xem_msg').innerHTML="*";
		document.getElementById('email').focus();
		return false;
	}
	else if(xcit=="")
	{
		document.getElementById('xci_msg').innerHTML="*";
		document.getElementById('city').focus();
		return false;
	}
	else if(!xadr.match(r_ad))
	{
		document.getElementById('xad_msg').innerHTML="*";
		document.getElementById('addr').focus();
		return false;
	}
	else if(ext != "jpg" && ext != "JPG")
	{
		document.getElementById('xpi_msg').innerHTML="*";
		document.getElementById('pic').focus();
		return false;
	}
	else if(pext != "jpg" && pext != "JPG")
	{
		document.getElementById('xpr_msg').innerHTML="*";
		document.getElementById('prf').focus();
		return false;
	}
	else if(lext != "jpg" && lext != "JPG")
	{
		document.getElementById('xlin_msg').innerHTML="*";
		document.getElementById('lin').focus();
		return false;
	}
	else
	{
		return true;	
	}	
}


/**********User Edit********/

function user_edit()
{
	document.getElementById('xun_msg').innerHTML="";
	document.getElementById('xge_msg').innerHTML="";
	document.getElementById('xmo_msg').innerHTML="";
	document.getElementById('xem_msg').innerHTML="";
	document.getElementById('xci_msg').innerHTML="";
	document.getElementById('xad_msg').innerHTML="";
	
	var xname=document.getElementById('uname').value;
	var xmob=document.getElementById('mobile').value;
	var xema=document.getElementById('email').value;
	var xcit=document.getElementById('city').value;
	var xadr=document.getElementById('addr').value;
	
	
	if(!xname.match(r_un))
	{
		document.getElementById('xun_msg').innerHTML="*";
		document.getElementById('uname').focus();
		return false;
	}
	else if(document.client_reg.gen[0].checked==false && document.client_reg.gen[1].checked==false)
	{
		document.getElementById('xge_msg').innerHTML="*";
		document.client_reg.gen[0].focus();
		return false;
	}
	else if(!xmob.match(r_mo))
	{
		document.getElementById('xmo_msg').innerHTML="*";
		document.getElementById('mobile').focus();
		return false;
	}
	else if(!xema.match(r_em))
	{
		document.getElementById('xem_msg').innerHTML="*";
		document.getElementById('email').focus();
		return false;
	}
	else if(!xpwd.match(r_pw))
	{
		document.getElementById('xpw_msg').innerHTML="*";
		document.getElementById('pwd').focus();
		return false;
	}
	else if(xpwd!=xrpw)
	{
		document.getElementById('xrp_msg').innerHTML="*";
		document.getElementById('rpwd').focus();
		return false;
	}
	else if(xcit=="")
	{
		document.getElementById('xci_msg').innerHTML="*";
		document.getElementById('city').focus();
		return false;
	}
	else if(!xadr.match(r_ad))
	{
		document.getElementById('xad_msg').innerHTML="*";
		document.getElementById('addr').focus();
		return false;
	}
	else
	{
		return true;	
	}	
}


/*************** Admin login ****************/

function adm_login_val()
{
	
	var aname=document.getElementById('aname').value;
	var apwd=document.getElementById('apwd').value;
	
	if(!aname.match(r_un))
	{
		document.getElementById('msg').innerHTML="Enter proper uname here.";
		return false;
	}
	else if(!apwd.match(r_pw))
	{
		document.getElementById('msg').innerHTML="Enter proper pwd.";
		return false;
	}
	else
	{
		return true;	
	}
		
}

