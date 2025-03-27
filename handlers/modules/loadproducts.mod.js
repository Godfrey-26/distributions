/**
 * load the packs
 */

//shows the list of products
export const showProducts = (data) =>{
    let list = '', symbol = '$';
    const listItems = data.map((item)=>{
          
          let cost = Number(12).toFixed(2) * Number(item.units)
          return list += `<li class="list-group-item d-flex justify-content-between align-items-center" data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-cost="${cost}" list>

  <div data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-cost="${cost}" list>
    
    <span class="text-secondary" style="font-size: smaller;" data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-cost="${cost}" list>Rhizobia Box - <span class="text-muted fs-6" data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-cost="${cost}" list>${item.type} (${item.measure})</span> <span class="" data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-cost="${cost}" list> (${item.boxes} - ${item.boxes > 1 ? 'boxes' : 'box'})</span></span>

  </div>

  <span class="text-success" data-barcode="${item.barcode}" data-type="${item.type}" data-packaging="${item.packaging}" data-measure="${item.measure}" data-measure="${cost}" list>
    ${symbol} ${cost.toFixed(2)}
  </span>

</li>`;
    });

    document.getElementById('rhizobia_list').innerHTML= `<ul class="list-group">${listItems}</ul>`;
}
//show something on search of a product

