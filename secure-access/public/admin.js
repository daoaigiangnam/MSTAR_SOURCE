(() => {
'use strict';
const $ = id => document.getElementById(id);
const roleCodes = ['IT_ADMIN','IT_SYSTEM','IT_HELPDESK','ONSITE','SUPER_ADMIN'];
let csrf = '';
let users = [];
let mfaMode = 'verify';
let pending = false;
let accessAssets=[];
let accessCredentials=[];
let terminalSocket=null;
let terminal=null;
let terminalFit=null;
let auditPage=1;
let auditPages=1;
const api = async (path, method='GET', body=null) => {
 const options={method,credentials:'same-origin',headers:{'Accept':'application/json'}};
 if(body!==null){options.headers['Content-Type']='application/json';options.headers['X-CSRF-Token']=csrf;options.body=JSON.stringify(body);}
 const response=await fetch('/api/v1'+path,options);
 const payload=await response.json().catch(()=>({success:false,error:{message:'Phản hồi máy chủ không hợp lệ.'}}));
 if(!response.ok||payload.success===false) throw new Error(payload.error?.message||'Yêu cầu không thành công.');
 return payload.data||{};
};
const show=(id,visible)=>$(id).classList.toggle('hidden',!visible);
const alert=(id,message,type='')=>{const el=$(id);el.textContent=message;el.className='alert'+(type?' '+type:'');show(id,true);};
const hideAlert=id=>show(id,false);
const setCsrf=async()=>{const d=await api('/auth/csrf');csrf=d.csrf_token;};
const roleChecks=(container,name,selected=[])=>{
 $(container).replaceChildren();
 roleCodes.forEach(code=>{
  const label=document.createElement('label');const input=document.createElement('input');
  input.type='checkbox';input.name=name;input.value=code;input.checked=selected.includes(code);
  label.append(input,document.createTextNode(code));$(container).append(label);
 });
};
const selectedRoles=(container)=>Array.from($(container).querySelectorAll('input:checked')).map(x=>x.value);
const login=async event=>{
 event.preventDefault();hideAlert('loginAlert');
 try{
  await setCsrf();
  const d=await api('/auth/login','POST',{username:$('username').value.trim(),password:$('password').value});
  csrf=d.csrf_token;pending=true;
  try{
   const enrollment=await api('/auth/mfa/enroll','POST',{});
   csrf=enrollment.csrf_token||csrf;mfaMode='confirm';show('enrollSecret',true);
   $('secretValue').textContent=enrollment.secret;
   alert('mfaInfo','Đây là lần thiết lập MFA đầu tiên. Hãy lưu khóa vào Authenticator và nhập mã hiện tại.','');
  }catch(e){
   if(!e.message.toLowerCase().includes('already enrolled')) throw e;
   mfaMode='verify';show('enrollSecret',false);
   $('mfaInfo').textContent='Nhập mã 6 chữ số từ ứng dụng Authenticator của bạn.';
  }
  show('loginForm',false);show('mfaForm',true);$('otp').focus();
 }catch(e){alert('loginAlert',e.message,'error');}
};
const verifyMfa=async event=>{
 event.preventDefault();
 try{
  const d=await api(mfaMode==='confirm'?'/auth/mfa/confirm':'/auth/mfa/verify','POST',{code:$('otp').value.trim()});
  csrf=d.csrf_token||csrf;pending=false;show('loginPanel',false);show('dashboard',true);show('customerPanel',true);show('assetPanel',true);show('vaultPanel',true);show('accessPanel',true);show('topActions',true);await loadUsers();await loadCustomers();await loadAssetTypes();await loadAssets();await loadVault();await loadAccessOptions();await loadAccessRequests();show('auditPanel',true);await loadAuditLogs();
 }catch(e){alert('mfaInfo',e.message,'error');}
};
const renderUsers=()=>{
 $('totalUsers').textContent=users.length;
 $('activeUsers').textContent=users.filter(u=>u.status==='active').length;
 $('disabledUsers').textContent=users.filter(u=>u.status!=='active').length;
 const body=$('userRows');body.replaceChildren();
 if(!users.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=5;td.textContent='Chưa có tài khoản.';tr.append(td);body.append(tr);return;}
 users.forEach(user=>{
  const tr=document.createElement('tr');
  const identity=document.createElement('td'),name=document.createElement('strong'),email=document.createElement('div'),username=document.createElement('div');
  name.textContent=user.full_name;email.className='sub';email.textContent=user.email;username.className='sub';username.textContent='@'+user.username;identity.append(name,email,username);
  const roles=document.createElement('td');(user.role_codes||'').split(',').filter(Boolean).forEach(code=>{const pill=document.createElement('span');pill.className='pill';pill.style.margin='2px';pill.textContent=code;roles.append(pill);});
  if(!roles.childNodes.length)roles.textContent='Chưa gán';
  const status=document.createElement('td'),badge=document.createElement('span');badge.className='pill '+user.status;badge.textContent=user.status;status.append(badge);
  const last=document.createElement('td');last.textContent=user.last_login_at||'Chưa đăng nhập';
  const actions=document.createElement('td'),wrap=document.createElement('div');wrap.className='actions';
  const roleBtn=document.createElement('button');roleBtn.className='secondary';roleBtn.textContent='Vai trò';roleBtn.addEventListener('click',()=>editRoles(user));
  const stateBtn=document.createElement('button');stateBtn.className=user.status==='active'?'danger':'secondary';stateBtn.textContent=user.status==='active'?'Vô hiệu hóa':'Kích hoạt';
  stateBtn.addEventListener('click',()=>changeStatus(user,user.status==='active'?'disabled':'active'));
  wrap.append(roleBtn,stateBtn);actions.append(wrap);tr.append(identity,roles,status,last,actions);body.append(tr);
 });
};
const loadCustomers=async()=>{
 try{
  const d=await api('/customers');const vaultSelect=$('vaultCustomer');if(vaultSelect){const vaultSelected=vaultSelect.value;vaultSelect.replaceChildren();const vo=document.createElement('option');vo.value='';vo.textContent='Chọn khách hàng';vaultSelect.append(vo);(d.items||[]).forEach(c=>{const o=document.createElement('option');o.value=c.id;o.textContent=c.name+' ('+c.code+')';vaultSelect.append(o);});if(vaultSelected)vaultSelect.value=vaultSelected;}const customerSelect=$('assetCustomer');const selected=customerSelect.value;customerSelect.replaceChildren();const first=document.createElement('option');first.value='';first.textContent='Chọn khách hàng';customerSelect.append(first);(d.items||[]).forEach(c=>{const o=document.createElement('option');o.value=c.id;o.textContent=c.name+' ('+c.code+')';customerSelect.append(o);});if(selected)customerSelect.value=selected;const rows=$('customerRows');rows.replaceChildren();const items=d.items||[];
  if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=5;td.textContent='Chưa có khách hàng trong phạm vi được cấp.';tr.append(td);rows.append(tr);return;}
  items.forEach(c=>{
   const tr=document.createElement('tr');
   const td1=document.createElement('td'),b=document.createElement('strong'),small=document.createElement('div');b.textContent=c.name;small.className='sub';small.textContent=c.code;td1.append(b,small);
   const td2=document.createElement('td'),badge=document.createElement('span');badge.className='pill '+c.status;badge.textContent=c.status;td2.append(badge);
   const td3=document.createElement('td');td3.textContent=c.branch_count;
   const td4=document.createElement('td');td4.textContent=c.member_count;
   const td5=document.createElement('td');td5.textContent='—';tr.append(td1,td2,td3,td4,td5);rows.append(tr);
  });
  hideAlert('customerAlert');
 }catch(e){alert('customerAlert',e.message,'error');}
};
const loadVaultAssets=async()=>{
 const customerId=$('vaultCustomer').value;const select=$('vaultAsset');select.replaceChildren();const first=document.createElement('option');first.value='';first.textContent='Chọn tài sản';select.append(first);if(!customerId)return;
 const d=await api('/assets?customer_id='+encodeURIComponent(customerId));(d.items||[]).forEach(a=>{const o=document.createElement('option');o.value=a.id;o.textContent=a.name+' ('+(a.management_ip||a.hostname||'')+')';select.append(o);});
};
const loadVault=async()=>{
 try{
  const d=await api('/credentials');const rows=$('vaultRows');rows.replaceChildren();const items=d.items||[];
  if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=6;td.textContent='Chưa có credential được cấp quyền hiển thị.';tr.append(td);rows.append(tr);return;}
  items.forEach(c=>{
   const tr=document.createElement('tr'),td1=document.createElement('td'),b=document.createElement('strong'),sub=document.createElement('div');b.textContent=c.label;sub.className='sub';sub.textContent='ID '+c.id;td1.append(b,sub);
   const td2=document.createElement('td');td2.textContent=c.asset_name;
   const td3=document.createElement('td');td3.textContent=c.credential_type;
   const td4=document.createElement('td');td4.textContent='v'+c.secret_version;
   const td5=document.createElement('td'),badge=document.createElement('span');badge.className='pill '+c.status;badge.textContent=c.status;td5.append(badge);
   const td6=document.createElement('td'),btn=document.createElement('button');btn.className='danger';btn.textContent='Thu hồi';btn.addEventListener('click',async()=>{if(!window.confirm('Thu hồi credential '+c.label+'?'))return;try{await api('/credentials/'+encodeURIComponent(c.id)+'/revoke','POST',{});await loadVault();alert('vaultAlert','Đã thu hồi credential.','ok');}catch(e){alert('vaultAlert',e.message,'error');}});td6.append(btn);tr.append(td1,td2,td3,td4,td5,td6);rows.append(tr);
  });
  hideAlert('vaultAlert');
 }catch(e){alert('vaultAlert',e.message,'error');}
};
const loadAssetTypes=async()=>{
 try{const d=await api('/asset-types');const select=$('assetType');select.replaceChildren();const first=document.createElement('option');first.value='';first.textContent='Chọn loại tài sản';select.append(first);(d.items||[]).forEach(t=>{const o=document.createElement('option');o.value=t.id;o.textContent=t.name+' ('+t.code+')';select.append(o);});}
 catch(e){alert('assetAlert',e.message,'error');}
};
const loadAssets=async()=>{
 try{
  const d=await api('/assets');const rows=$('assetRows');rows.replaceChildren();const items=d.items||[];
  if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=7;td.textContent='Chưa có tài sản trong phạm vi được cấp.';tr.append(td);rows.append(tr);return;}
  items.forEach(a=>{
   const tr=document.createElement('tr'),name=document.createElement('td'),strong=document.createElement('strong'),sub=document.createElement('div');strong.textContent=a.name;sub.className='sub';sub.textContent=a.hostname||'—';name.append(strong,sub);
   const customer=document.createElement('td');customer.textContent=a.customer_name;
   const type=document.createElement('td');type.textContent=a.type_name||a.asset_type||'—';
   const ip=document.createElement('td');ip.textContent=a.management_ip||'—';
   const critical=document.createElement('td');critical.textContent=a.criticality||'medium';
   const status=document.createElement('td');status.textContent=a.status;
   const action=document.createElement('td'),btn=document.createElement('button');btn.className='secondary';btn.textContent='Xem';btn.addEventListener('click',async()=>{try{const detail=await api('/assets/'+encodeURIComponent(a.id));$('assetDetail').textContent=JSON.stringify(detail.item,null,2);}catch(e){alert('assetAlert',e.message,'error');}});action.append(btn);
   tr.append(name,customer,type,ip,critical,status,action);rows.append(tr);
  });
  hideAlert('assetAlert');
 }catch(e){alert('assetAlert',e.message,'error');}
};
const loadAccessOptions=async()=>{
 try{
  const [assets,credentials]=await Promise.all([api('/assets'),api('/credentials')]);
  accessAssets=assets.items||[];accessCredentials=credentials.items||[];
  const assetSelect=$('accessAsset');assetSelect.replaceChildren();const first=document.createElement('option');first.value='';first.textContent='Chọn tài sản';assetSelect.append(first);
  accessAssets.filter(a=>a.status==='active').forEach(a=>{const o=document.createElement('option');o.value=a.id;o.textContent=a.customer_name+' · '+a.name;assetSelect.append(o);});
  updateAccessCredentials();
 }catch(e){alert('accessAlert',e.message,'error');}
};
const updateAccessCredentials=()=>{
 const assetId=String($('accessAsset').value||'');const select=$('accessCredential');select.replaceChildren();const first=document.createElement('option');first.value='';first.textContent='Chọn credential';select.append(first);
 accessCredentials.filter(c=>String(c.asset_id)===assetId&&c.status==='active'&&['password','ssh_key'].includes(c.credential_type)).forEach(c=>{const o=document.createElement('option');o.value=c.id;o.textContent=c.label+' · '+c.credential_type;select.append(o);});
};
const loadAuditLogs=async()=>{
 try{
  const q=new URLSearchParams({page:String(auditPage),per_page:'50'});
  if($('auditFrom').value)q.set('from',$('auditFrom').value);
  if($('auditTo').value)q.set('to',$('auditTo').value);
  if($('auditResult').value)q.set('result',$('auditResult').value);
  if($('auditAction').value.trim())q.set('action',$('auditAction').value.trim());
  const d=await api('/audit-logs?'+q.toString());const rows=$('auditRows');rows.replaceChildren();
  const items=d.items||[],p=d.pagination||{};auditPages=Math.max(1,Number(p.pages||1));
  $('auditSummary').textContent='Tổng '+(p.total||0)+' sự kiện · Trang '+(p.page||1)+'/'+auditPages;
  $('auditPrev').disabled=auditPage<=1;$('auditNext').disabled=auditPage>=auditPages;
  if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=7;td.textContent='Không có sự kiện phù hợp.';tr.append(td);rows.append(tr);return;}
  items.forEach(item=>{
   const tr=document.createElement('tr');
   const values=[item.created_at||'—',(item.full_name||item.username||'System')+(item.user_id?' · #'+item.user_id:''),item.customer_name||'Platform',item.action||'—',(item.resource_type||'')+(item.resource_id?' · '+item.resource_id:''),item.source_ip||'—',item.result||'—'];
   values.forEach((value,index)=>{const td=document.createElement('td');td.textContent=String(value);if(index===6){const pill=document.createElement('span');pill.className='pill '+(value==='success'?'active':'disabled');pill.textContent=String(value);td.replaceChildren(pill);}tr.append(td);});
   rows.append(tr);
  });
  hideAlert('auditAlert');
 }catch(e){alert('auditAlert',e.message,'error');$('auditSummary').textContent='Không thể tải nhật ký';}
};
const loadAccessRequests=async()=>{
 try{
  const d=await api('/access-requests');const rows=$('accessRows');rows.replaceChildren();const items=d.items||[];
  if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=5;td.textContent='Chưa có yêu cầu truy cập.';tr.append(td);rows.append(tr);return;}
  items.forEach(s=>{
   const tr=document.createElement('tr');
   const who=document.createElement('td');who.textContent=(s.full_name||s.username)+' · '+(s.created_at||'');
   const asset=document.createElement('td');asset.textContent=(s.customer_name||'')+' · '+(s.asset_name||'');
   const reason=document.createElement('td');reason.textContent=s.requested_reason||'—';
   const state=document.createElement('td'),pill=document.createElement('span');pill.className='pill '+s.status;pill.textContent=s.status;state.append(pill);
   const actions=document.createElement('td'),wrap=document.createElement('div');wrap.className='actions';
   if(s.status==='requested'){const approve=document.createElement('button');approve.textContent='Phê duyệt';approve.addEventListener('click',async()=>{try{await api('/access-requests/'+encodeURIComponent(s.id)+'/approve','POST',{});await loadAccessRequests();alert('accessAlert','Đã phê duyệt yêu cầu.','ok');}catch(e){alert('accessAlert',e.message,'error');}});wrap.append(approve);}
   if(s.status==='authorized'&&s.protocol==='ssh'){const launch=document.createElement('button');launch.textContent='Launch SSH';launch.addEventListener('click',()=>launchSSH(s));wrap.append(launch);}
   if(s.can_terminate&&(s.status==='active'||s.status==='launching')){const stop=document.createElement('button');stop.className='danger';stop.textContent='Ngắt phiên SSH';stop.addEventListener('click',async()=>{const reason=window.prompt('Lý do ngắt phiên SSH:','Admin yêu cầu kết thúc phiên');if(reason===null)return;if(!reason.trim())return alert('accessAlert','Cần nhập lý do ngắt phiên.','error');try{await api('/access-requests/'+encodeURIComponent(s.id)+'/terminate','POST',{reason:reason.trim()});alert('accessAlert','Đã gửi lệnh ngắt phiên. Gateway sẽ thực hiện trong tối đa khoảng 5 giây.','ok');await loadAccessRequests();}catch(e){alert('accessAlert',e.message,'error');}});wrap.append(stop);}
   if(s.status==='active'){const close=document.createElement('button');close.className='secondary';close.textContent='Đóng terminal này';close.addEventListener('click',()=>disconnectTerminal());wrap.append(close);}
   if(!wrap.childNodes.length)wrap.textContent='—';actions.append(wrap);tr.append(who,asset,reason,state,actions);rows.append(tr);
  });
  hideAlert('accessAlert');
 }catch(e){alert('accessAlert',e.message,'error');}
};
const launchSSH=async session=>{
 try{
  const ticket=await api('/access-requests/'+encodeURIComponent(session.id)+'/launch-ticket','POST',{});
  show('terminalPanel',true);$('terminalTitle').textContent='SSH · '+session.asset_name;$('terminalStatus').textContent='Đang kết nối Gateway…';
  if(!window.Terminal||!window.FitAddon)throw new Error('Không tải được thư viện terminal. Kiểm tra kết nối Internet/CDN.');
  if(terminal){terminal.dispose();terminal=null;}
  $('terminalHost').replaceChildren();terminal=new window.Terminal({cursorBlink:true,convertEol:true,scrollback:3000,fontSize:13,theme:{background:'#080d12',foreground:'#e7edf5'}});
  terminalFit=new window.FitAddon.FitAddon();terminal.loadAddon(terminalFit);terminal.open($('terminalHost'));terminalFit.fit();
  const scheme=location.protocol==='https:'?'wss:':'ws:';terminalSocket=new WebSocket(scheme+'//'+location.host+'/gateway/ws');terminalSocket.binaryType='arraybuffer';
  terminalSocket.onopen=()=>terminalSocket.send(JSON.stringify({ticket:ticket.ticket}));
  terminalSocket.onmessage=event=>{if(typeof event.data==='string'){let m={};try{m=JSON.parse(event.data)}catch(_){}if(m.type==='ready'){$('terminalStatus').textContent='Đã kết nối SSH · '+session.asset_name;terminal.focus();}else terminal.write(event.data);}else terminal.write(new Uint8Array(event.data));};
  terminalSocket.onerror=()=>{$('terminalStatus').textContent='Lỗi kết nối WebSocket Gateway.';};
  terminalSocket.onclose=()=>{$('terminalStatus').textContent='Phiên SSH đã đóng.';loadAccessRequests();};
  terminal.onData(data=>{if(terminalSocket&&terminalSocket.readyState===WebSocket.OPEN)terminalSocket.send(new TextEncoder().encode(data));});
  terminal.onResize(size=>{if(terminalSocket&&terminalSocket.readyState===WebSocket.OPEN)terminalSocket.send(JSON.stringify({type:'resize',cols:size.cols,rows:size.rows}));});
  window.addEventListener('resize',fitTerminal);
 }catch(e){alert('accessAlert',e.message,'error');}
};
const fitTerminal=()=>{if(terminalFit&&terminalSocket&&terminalSocket.readyState===WebSocket.OPEN){terminalFit.fit();}};
const disconnectTerminal=()=>{if(terminalSocket){terminalSocket.close(1000,'user requested disconnect');terminalSocket=null;}show('terminalPanel',false);loadAccessRequests();};
$('accessAsset').addEventListener('change',updateAccessCredentials);
$('accessRequestForm').addEventListener('submit',async event=>{event.preventDefault();try{await api('/access-requests','POST',{asset_id:$('accessAsset').value,credential_id:$('accessCredential').value,reason:$('accessReason').value.trim()});$('accessReason').value='';alert('accessAlert','Đã gửi yêu cầu. Chờ người có quyền phê duyệt.','ok');await loadAccessRequests();}catch(e){alert('accessAlert',e.message,'error');}});
$('reloadAccess').addEventListener('click',()=>{loadAccessOptions();loadAccessRequests();loadAuditLogs();});
$('reloadAudit').addEventListener('click',()=>{auditPage=1;loadAuditLogs();});
$('exportAudit').addEventListener('click',()=>{
 const q=new URLSearchParams();
 if($('auditFrom').value)q.set('from',$('auditFrom').value);
 if($('auditTo').value)q.set('to',$('auditTo').value);
 if($('auditResult').value)q.set('result',$('auditResult').value);
 if($('auditAction').value.trim())q.set('action',$('auditAction').value.trim());
 window.open('/api/v1/audit-logs/export?'+q.toString(),'_blank','noopener');
});
['auditFrom','auditTo','auditResult'].forEach(id=>$(id).addEventListener('change',()=>{auditPage=1;loadAuditLogs();}));
$('auditAction').addEventListener('change',()=>{auditPage=1;loadAuditLogs();});
$('auditPrev').addEventListener('click',()=>{if(auditPage>1){auditPage--;loadAuditLogs();}});
$('auditNext').addEventListener('click',()=>{if(auditPage<auditPages){auditPage++;loadAuditLogs();}});
$('terminalClose').addEventListener('click',disconnectTerminal);

const loadUsers=async()=>{
try{const d=await api('/users');users=d.items||[];renderUsers();hideAlert('dashboardAlert');}
 catch(e){alert('dashboardAlert',e.message,'error');}
};
const editRoles=async user=>{
 const current=(user.role_codes||'').split(',').filter(Boolean);
 const promptText='Nhập vai trò, phân cách bằng dấu phẩy.\n'+roleCodes.join(', ')+'\n\nHiện tại: '+current.join(', ');
 const value=window.prompt(promptText,current.join(', '));if(value===null)return;
 const roles=value.split(',').map(x=>x.trim().toUpperCase()).filter(Boolean);
 try{await api('/users/'+encodeURIComponent(user.id)+'/roles','POST',{roles});alert('dashboardAlert','Đã cập nhật vai trò cho '+user.full_name+'.','ok');await loadUsers();}
 catch(e){alert('dashboardAlert',e.message,'error');}
};
const changeStatus=async(user,status)=>{
 if(!window.confirm((status==='active'?'Kích hoạt':'Vô hiệu hóa')+' tài khoản '+user.username+'?'))return;
 try{await api('/users/'+encodeURIComponent(user.id)+'/status','POST',{status});alert('dashboardAlert','Đã cập nhật trạng thái tài khoản.','ok');await loadUsers();}
 catch(e){alert('dashboardAlert',e.message,'error');}
};
$('loginForm').addEventListener('submit',login);
$('mfaForm').addEventListener('submit',verifyMfa);
$('backLogin').addEventListener('click',()=>{show('mfaForm',false);show('loginForm',true);$('password').value='';});
$('showCreate').addEventListener('click',()=>{roleChecks('newRoles','roles',['IT_HELPDESK']);show('createPanel',true);});
$('hideCreate').addEventListener('click',()=>show('createPanel',false));
$('createForm').addEventListener('submit',async event=>{
 event.preventDefault();hideAlert('createAlert');
 try{
  await api('/users','POST',{username:$('newUsername').value.trim(),email:$('newEmail').value.trim(),full_name:$('newFullName').value.trim(),password:$('newPassword').value,roles:selectedRoles('newRoles')});
  $('createForm').reset();show('createPanel',false);alert('dashboardAlert','Tạo tài khoản thành công. Nhân viên cần đăng ký MFA khi đăng nhập lần đầu.','ok');await loadUsers();
 }catch(e){alert('createAlert',e.message,'error');}
});
$('refreshBtn').addEventListener('click',()=>{loadUsers();loadCustomers();loadAssets();loadVault();loadAccessOptions();loadAccessRequests();loadAuditLogs();});
$('reloadCustomers').addEventListener('click',loadCustomers);
$('reloadAssets').addEventListener('click',loadAssets);
$('reloadVault').addEventListener('click',loadVault);
$('vaultCustomer').addEventListener('change',()=>loadVaultAssets().catch(e=>alert('vaultAlert',e.message,'error')));
$('vaultForm').addEventListener('submit',async event=>{event.preventDefault();const secret={};[['username','vaultUsername'],['password','vaultPassword'],['private_key','vaultPrivateKey'],['passphrase','vaultPassphrase'],['token','vaultToken'],['notes','vaultNotes']].forEach(([key,id])=>{const value=$(id).value;if(value)secret[key]=value;});try{await api('/credentials','POST',{customer_id:$('vaultCustomer').value,asset_id:$('vaultAsset').value,label:$('vaultLabel').value.trim(),credential_type:$('vaultType').value,secret});$('vaultForm').reset();$('vaultAsset').replaceChildren();['vaultPassword','vaultPrivateKey','vaultPassphrase','vaultToken','vaultNotes'].forEach(id=>$(id).value='');alert('vaultAlert','Đã mã hóa và lưu credential. Secret không được trả lại từ API.','ok');await loadVault();}catch(e){alert('vaultAlert',e.message,'error');}});
$('assetForm').addEventListener('submit',async event=>{event.preventDefault();try{await api('/assets','POST',{customer_id:$('assetCustomer').value,type_id:$('assetType').value,name:$('assetName').value.trim(),hostname:$('assetHostname').value.trim(),management_ip:$('assetIP').value.trim(),manufacturer:$('assetManufacturer').value.trim(),model:$('assetModel').value.trim(),serial_number:$('assetSerial').value.trim(),environment:$('assetEnvironment').value||null,criticality:$('assetCriticality').value,status:'active'});$('assetForm').reset();$('assetCriticality').value='medium';alert('assetAlert','Đã tạo tài sản.','ok');await loadAssets();}catch(e){alert('assetAlert',e.message,'error');}});
$('customerForm').addEventListener('submit',async event=>{event.preventDefault();try{await api('/customers','POST',{code:$('customerCode').value.trim(),name:$('customerName').value.trim(),contact_name:$('customerContact').value.trim(),contact_email:$('customerEmail').value.trim(),contact_phone:$('customerPhone').value.trim()});$('customerForm').reset();alert('customerAlert','Đã tạo khách hàng.','ok');await loadCustomers();}catch(e){alert('customerAlert',e.message,'error');}});
$('logoutBtn').addEventListener('click',async()=>{
 try{await api('/auth/logout','POST',{});}catch(e){}
 csrf='';users=[];show('dashboard',false);show('customerPanel',false);show('assetPanel',false);show('vaultPanel',false);show('accessPanel',false);show('auditPanel',false);disconnectTerminal();show('topActions',false);show('loginPanel',true);show('loginForm',true);show('mfaForm',false);$('password').value='';$('otp').value='';hideAlert('loginAlert');
});
})();
