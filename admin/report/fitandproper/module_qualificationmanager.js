M.report_fitandproper = {
    select: null,
    level: null,
    qcodes: null,

    init: function(Y,t_qcodes) {
		var context = M.report_fitandproper;
		context.select = document.getElementById('id_qualification');
		context.level = document.getElementById('id_nqf');
		context.qcodes = Y.JSON.parse(t_qcodes);		
		Y.on('change', context.selectlevel, context.select);
	},
	
	selectlevel: function(Y) {
		var context = M.report_fitandproper;
		
		scode = context.select.value;
		if(scode == 0)
		{
			context.level.value = '';
		}else
		{
			for(var key in context.qcodes) 
			{			
				if(key == scode)
				{					
					context.level.value = context.qcodes[key];
				}
			}
		}
	}
}