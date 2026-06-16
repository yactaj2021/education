//const api="https://www.breakingbadapi.com/api/characters";

const apiw="Wilaya_Of_Algeria.json";
const apic="Commune_Of_Algeria.json";

async function getWil(){
    const response = await fetch(apiw);
    const data = await response.json();
    //const print = data.map(m=>m.mat);
    printWilc(data);
}
//------------------------------------------------------------------
function printWilc(data){
    const  liw = document.getElementById("liw");
     let wtex='<select class="sel" onchange="setWilc(this.value)"><option>اختر رمز الولاية';
     data.forEach((el) => wtex+='<option>'+el.code+'</option>');
     wtex+='</select>';
     liw.innerHTML = wtex;
}
//-------------------------------------------------------------------
async function setWilc(ele){
    const response = await fetch(apiw);
    const data = await response.json();
    data.forEach((el) =>{if(el.code===ele)
    {
   const wilc = document.getElementById("wilc");
    wilc.value=el.ar_name;
    }
});
     getCommuns(ele);
}
//------------------------------------------------------------
      async function getCommuns(cle){
    const lic = document.getElementById("lic");
    const response = await fetch(apic);
    const data = await response.json();
    //com.innerHTML='';
    let ctex='<select class="sel" onchange="setcomc(this.value)"><option>البلدية';
    data.forEach((cl) =>{if(cl.wilaya_id===cle) ctex+='<option>'+cl.ar_name+'</option>'});
         ctex+='</select>';
     lic.innerHTML=ctex;
}
  //----------------------------------------------------------------------------------
  function setcomc(cc){
   const coc = document.getElementById("comc");
    coc.value = cc;

  }
  //------------------------------------------------------------------------------ 
  const selgra = document.getElementById("selgra");
  selgra.addEventListener("change",function(){
     const inpgra = document.getElementById("grade");
     if(selgra.value!=="اختر الرتبة")
          inpgra.value=selgra.value;
     else inpgra.value="";
     })
  
  //---------------------------------------------------------------------- 
getWil();

function initialise(){
     const  lic = document.getElementById("lic");
     lic.innerHTML='<select class="sel"  onchange="getcom(this.value)><option value="">البلدية</option></select>';
     lic.classList.add("sel");
}