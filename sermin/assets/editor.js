wp.customize.control('sermin_carousels',control=>{
 const root=control.container[0].querySelector('.sr-editor');
 if(!root)return;
 const list=root.querySelector('.sr-list'), cfg=serminEditor;
 const defaults={title:'',subtitle:'',source:'latest',term:0,ids:'',count:8,sort:'default',url:'',order:35,bg:'#fbf8f5',auto:false,seconds:5};
 let rows=[];
 try{const parsed=JSON.parse(control.setting.get());if(Array.isArray(parsed))rows=parsed.map(row=>({...defaults,...row}));}catch{}
 const save=()=>control.setting.set(JSON.stringify(rows));
 const sort=()=>rows.sort((a,b)=>a.order-b.order);
 function node(parent,tag,text){
   const el=document.createElement(tag);if(text)el.textContent=text;parent.append(el);return el;
 }
 function draw(active){
   list.replaceChildren();sort();
   rows.forEach((row,i)=>{
     const box=node(list,'details');
     box.style.cssText='padding:10px;margin-bottom:10px;background:white;border:1px solid #ccc';
     box.open=row===active;
     const heading=node(box,'summary');
     heading.style.cssText='cursor:pointer;font-weight:bold;padding-block:6px;overflow-wrap:anywhere';
     const title=()=>heading.textContent=row.order+' · '+(row.title||cfg.name);
     title();
     function action(label,fn,disabled=false){
       const btn=node(box,'button',label);btn.type='button';btn.className='button';btn.disabled=disabled;btn.onclick=fn;
     }
     function move(to){
       const other=rows[to];
       [row.order,other.order]=[other.order,row.order];
       [rows[i],rows[to]]=[other,row];save();draw(row);
     }
     action(cfg.up,()=>move(i-1),!i);action(cfg.down,()=>move(i+1),i===rows.length-1);
     action(cfg.remove,()=>{rows.splice(i,1);save();draw();root.querySelector('.sr-add').focus();});
     const inputs={};
     function options(input,data,value){
       input.replaceChildren();
       for(const [k,v] of Object.entries(data))input.add(new Option(v,k));
       input.value=String(value);
     }
     function conditional(){
       inputs.term.parentNode.hidden=!cfg.terms[row.source];
       if(cfg.terms[row.source])options(inputs.term,cfg.terms[row.source],row.term);
       inputs.ids.parentNode.hidden=row.source!=='manual';
       inputs.seconds.parentNode.hidden=!row.auto;
     }
     for(const [k,label] of Object.entries(cfg.labels)){
       const wrap=node(box,'div');wrap.style.marginTop='9px';
       const id='sr-'+i+'-'+k;node(wrap,'label',label).htmlFor=id;
       const choices={source:cfg.sources,sort:cfg.sorts,term:{}}[k];
       const field=inputs[k]=node(wrap,choices?'select':'input');field.id=id;
       if(choices)options(field,choices,row[k]);
       else{
         field.type=({auto:'checkbox',bg:'color',count:'number',seconds:'number',order:'number'})[k]||'text';
         if(k==='auto')field.checked=row.auto;
         else field.value=row[k];
         if(field.type==='number'){
           field.min=({order:0,count:1,seconds:2})[k];field.max=({order:99999,count:48,seconds:60})[k];
         }
       }
       if(k!=='auto')field.style.cssText='width:100%;display:block';
       field.oninput=()=>{
         row[k]=k==='auto'?field.checked:field.value;
         if(k==='source')row.term=0;
         if(k==='source'||k==='auto')conditional();
         title();save();
       };
       if(k==='order')field.onchange=()=>{sort();save();draw(row);};
     }
     conditional();if(box.open)heading.focus();
   });
 }
 root.querySelector('.sr-add').onclick=()=>{
   const row={...defaults,order:rows.length?Number(rows.at(-1).order)+1:35};
   rows.push(row);save();draw(row);
 };
 draw();
});
