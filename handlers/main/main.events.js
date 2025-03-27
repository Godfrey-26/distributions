window.onclick = (event) => {
    event.preventDefault();
    let element = event.target;
    
    var attr = element.hasAttribute('data-remove');

    if(element.hasAttribute('data-remove') || element.hasAttribute('selects'))
    {
       if(element.hasAttribute('data-remove'))element.offsetParent.remove(); 
       return;
    }

    if(element.hasAttribute('list')){
        let obj = {boxes: 0, boxId: null}, 
        amount = prompt("Enter number of boxes");
         
       element.attributes.removeNamedItem('class');
   
       Object.entries(element.attributes).map(([key, value], i)=>{
            obj[value.nodeName] = value.nodeValue;
            i++;
       });
       
       obj['boxes'] = amount;
       obj['cost'] = amount * obj['data-cost'];
       
       createCartList(obj);
   

    }
    
}

function createCartList(item)
{
    let selected = document.getElementById('selected');

    if(selected){
        selected.innerHTML += `<li class="list-group-item d-flex justify-content-between align-items-center" data-barcode="${item['data-barcode']}" data-type="${item['data-type']}" data-packaging="${item['data-packaging']}" data-measure="${item['data-measure']}" selects>Rhizobia Box <span class="text-muted fs-6" data-barcode="${item['data-barcode']}" data-type="${item['data-type']}" data-packaging="${item['data-packaging']}" data-measure="${item['data-measure']}" selects>
                <div selects>
    
                    <span class="text-secondary" style="font-size: smaller;" selects>${item['data-type']} (${item['data-measure']}) </span> <span selects> (${item['boxes']} ${item['boxes'] > 1 ? 'boxes' : 'box'})</span></span>

                </div>

                    $ ${item['cost'].toFixed(2)}

                    <a href="#" class="text-danger ms-2" data-remove>

                    <i class="fas fa-trash-alt" data-remove></i>

                    </a>

                </span>
        </li>`;
    }
}


