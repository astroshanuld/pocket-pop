const accountMenu=document.querySelector('.account');
if (accountMenu) {
  document.addEventListener('click',event=>{
    if (!accountMenu.contains(event.target)) accountMenu.open=false;
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape' && accountMenu.open){
      accountMenu.open=false;
      accountMenu.querySelector('summary').focus();
    }
  });
}
const filter=document.querySelector('#filter');
filter?.addEventListener('input',()=>{
  const q=filter.value.trim().toLowerCase();
  document.querySelectorAll('.receipt').forEach(el=>el.hidden=!el.textContent.toLowerCase().includes(q));
  document.querySelectorAll('.day').forEach(el=>el.hidden=!el.querySelector('.receipt:not([hidden])'));
  document.querySelector('#none').hidden=!!document.querySelector('.receipt:not([hidden])');
});
const form=document.querySelector('#editor');
if(form){
  const list=document.querySelector('#items'), add=document.querySelector('#add');
  function refresh(){
    const expense=form.elements.type.value==='expense';
    let cents=0;
    [...list.children].forEach((row,i)=>{
      row.querySelectorAll('[name]').forEach(el=>el.name=el.name.replace(/^items\[\d+\]/,'items['+i+']'));
      cents+=Math.round(Number(row.querySelector('.price').value)*100);
      row.querySelector('.remove').disabled=list.children.length===1;
      row.querySelector('.claim').hidden=!expense;
      row.querySelector('.received').hidden=!expense||row.querySelector('select').value!=='received';
    });
    add.disabled=list.children.length>=100;
    document.querySelector('#total').textContent=form.elements.currency.value+' '+(cents/100).toFixed(2);
  }
  add.onclick=()=>{
    const row=list.firstElementChild.cloneNode(true);
    row.querySelectorAll('input,select').forEach(el=>el.value=el.name.endsWith('[category]')?form.dataset.other:'');
    list.append(row);refresh();row.querySelector('input').focus();
  };
  list.onclick=e=>{if(e.target.matches('.remove')){e.target.closest('.item').remove();refresh()}};
  form.oninput=refresh;form.onchange=refresh;refresh();
}

document.querySelectorAll('.amount-toggle').forEach(button => {
  const amount = document.getElementById(button.getAttribute('aria-controls'));
  const mask = amount.textContent;
  const label = button.previousElementSibling.textContent;
  function showAmount(visible) {
    amount.textContent = visible ? amount.dataset.amount : mask;
    button.setAttribute('aria-expanded', String(visible));
    button.title = (visible ? button.dataset.hide+' ' : button.dataset.show+' ') + label;
    button.setAttribute('aria-label', button.title);
  }
  button.addEventListener('click', () => showAmount(button.getAttribute('aria-expanded') !== 'true'));
  window.addEventListener('pagehide', () => showAmount(false));
});
