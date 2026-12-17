const $=id=>document.getElementById(id);let sequence=0;
async function load(){const serial=++sequence;
 $('error').textContent='';$('count').textContent='Loading…';$('results').replaceChildren();
 try{const query=new URLSearchParams({as_of:$('date').value,q:$('query').value,status:$('state').value});
 const response=await fetch('api.php?'+query,{headers:{Accept:'application/json'}});const data=await response.json();if(serial!==sequence)return;if(!response.ok)throw new Error(data.error||'Request failed');
 $('count').textContent=data.count+' example deadlines';
 $('results').replaceChildren(...data.deadlines.map(item=>{const row=document.createElement('article'),title=document.createElement('h3'),program=document.createElement('p'),date=document.createElement('p'),badge=document.createElement('span');title.textContent=item.institution;program.textContent=item.program;date.textContent=item.deadline+' · '+(item.days_remaining<0?(-item.days_remaining)+' days past':item.days_remaining+' days remaining');badge.textContent=item.status;badge.className='state '+item.status;row.append(title,program,date,badge);return row}));
 }catch(e){if(serial===sequence){$('count').textContent='Unable to load';$('error').textContent=e.message;}}
}
$('filters').addEventListener('submit',e=>{e.preventDefault();load()});load();
