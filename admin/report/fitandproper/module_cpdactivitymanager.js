M.report_fitandproper = {
    select: null,
    level: null,    
    category_select: null,
    subcategory_select: null,

    init: function(Y,t_qcodes) {
		var context = M.report_fitandproper;
		context.select = document.getElementById('id_activity');
		context.level = document.getElementById('id_hours');
		context.category_select = document.getElementById('id_category');
		context.subcategory_select = document.getElementById('id_subcategory');
				
		Y.on('change', context.selectdata, context.select);		
	},
	
	selectdata: function(Y) {
		var context = M.report_fitandproper;
		
		var handlers = {
		  success: success,
		  failure: failure 
		};
		function success( t ) { 
			YUI().use('json-parse', function (Y) {
				var data = Y.JSON.parse(t.responseText);
							
				context.level.value = data.hours;
				if(data.count > 0)
				{
					context.category_select.value = data.category
					
					context.subcategory_select.options.length = 0;
					for(var key in data.subcategories) 
					{						
						context.subcategory_select.options[context.subcategory_select.options.length] = new Option(data.subcategories[key],key,false,false);
					}
				}
			});
		}
		function failure( t ) { 
		  alert( 'There was an error: ' + t.statusText); 
		}
		
		if(context.select.value != 0)
		{
			call = YAHOO.util.Connect.asyncRequest('GET', 'cpdactivitymanager_ajax.php?aid='+context.select.value, handlers);
		}
	}
}