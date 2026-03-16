M.report_fitandproper = {
    select: null,
    subselect: null,    

    init: function(Y) {
		var context = M.report_fitandproper;
		context.select = document.getElementById('id_category');
		context.subselect = document.getElementById('id_subcategory');
				
		Y.on('change', context.getcats, context.select);		
	},
	
	getcats: function(Y) {
		var context = M.report_fitandproper;
		
		var handlers = {
		  success: success,
		  failure: failure 
		};
		function success( t ) { 
			YUI().use('json-parse', function (Y) {
				var data = Y.JSON.parse(t.responseText);
								
				if(data.count > 0)
				{
					context.subselect.options.length = 0;
					for(var key in data.categories) 
					{						
						context.subselect.options[context.subselect.options.length] = new Option(data.categories[key].name,data.categories[key].id,false,false);
					}
				}else
				{					
					context.subselect.options.length = 0;
					context.subselect.options[0] = new Option('This category has no sub categories',0,false,false);
				}
			});
			document.getElementById('id_submitbutton').disabled = false;
		}
		function failure( t ) { 
		  alert( 'There was an error: ' + t.statusText);
		  document.getElementById('id_submitbutton').disabled = false;
		}
		
		if(context.select.value != 0)
		{
			document.getElementById('id_submitbutton').disabled = true;
			call = YAHOO.util.Connect.asyncRequest('GET', 'cpdactivityadmin_ajax.php?cid='+context.select.value, handlers);			
		}
	}	
}