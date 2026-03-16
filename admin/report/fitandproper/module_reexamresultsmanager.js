M.report_fitandproper = {
    level: null,
    exam_select: null,

    init: function(Y,t_qcodes) {
		var context = M.report_fitandproper;
		context.level = document.getElementById('id_level');
		context.exam_select = document.getElementById('id_re_exam');

		Y.on('change', context.selectdata, context.level);
	},

	selectdata: function(Y) {
		var context = M.report_fitandproper;

		var handlers = {
		  success: success,
		  failure: failure
		};

                //add exams from level to exams list
                function success( t ) {
			YUI().use('json-parse', function (Y) {
				var data = Y.JSON.parse(t.responseText);

				if(data.count > 0)
				{

					context.exam_select.options.length = 0;
                                        context.exam_select.options[context.exam_select.options.length] = new Option("Select Re Exam",0,false,false);
					for(var key in data.exams)
					{
						context.exam_select.options[context.exam_select.options.length] = new Option(data.exams[key],key,false,false);
					}
				}
			});
		}
		function failure( t ) {
		  alert( 'There was an error: ' + t.statusText);
		}

                //call ajax for options or add default option to exams list depends on selected exam
		if(context.level.value != 0)
		{
			call = YAHOO.util.Connect.asyncRequest('GET', 'reexamresultsmanager_ajax.php?lid='+context.level.value, handlers);
		} else {
                    context.exam_select.options.length = 0;
                    context.exam_select.options[context.exam_select.options.length] = new Option("Select Re Level first",0,false,false);
                }
	}
}