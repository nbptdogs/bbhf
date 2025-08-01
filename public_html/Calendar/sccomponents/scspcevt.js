// ********* ********* ********* ********* ********* ********* ********* ********* *********
// Special Event function
// This function allows you set events for every weekday or for holidays
//
// VARIABLE			DATA TYPE	DESCRIPTION
// y				number		the 4-digit year (i.e. 2002)
// m				number		the month (1=jan, 2=feb,... 12=dec)
// d				number		the day
// dte				date		the full date
// intWeekday			number		day of the week (0=sun; 1=mon; 2=tue, ..., 6=sat)
// intWeekOfYear		number		week number of the year
// intWeekOfMonth		number		week number of month (1st Sunday, 2nd Sunday, ...)
// blnLast			boolean		is this the Last Weekday of the month
// dteEaster			date		the full date of Easter Sunday for the year
// dteMardiGras			date		the full date of Mardi Gras Tuesday for the year
// dteAshWednesday		date		the full date of Ash Wednesday for the year
// dteGoodFriday		date		the full date of Good Friday for the year
// ********* ********* ********* ********* ********* ********* ********* ********* *********
function scSpecialEvent(dte) {
	var objEvent;
	var arrEvents = new Array();
	var dteCurrent = new Date();
	
	var m = dte.getMonth() + 1;
	var d = dte.getDate();
	var y = dte.getFullYear();
	var intWeekday = dte.getDay();
	var intWeekOfYear = dte.weekOfYear();
	var intWeekOfMonth = dte.weekOfMonth();

	var intLastMonth = new Date(y, m-1, d+7).getMonth();
	if (intLastMonth == 0) intLastMonth = 12;
	var blnLast = ( intLastMonth == m );

	var dteEaster = fscEaster(y);
	var dteMardiGras = dteEaster.add("d", -47);
	var dteAshWednesday = dteEaster.add("d", -46);
	var dteGoodFriday = dteEaster.add("d", -2);

	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** current date
	// ********* ********* ********* ********* ********* ********* ********* *********

	// *** current day event
	if ( dte.equalsTo(dteCurrent) ) {
		objEvent = new EventObj(m,d,y, "TODAY", null, "scToday");
		arrEvents[arrEvents.length] = objEvent;
	};
	
	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** every weekday functions
	// ********* ********* ********* ********* ********* ********* ********* *********

	// every sunday
	
	
	// every 2nd saturday 
	

	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** holidays
	// ********* ********* ********* ********* ********* ********* ********* *********
	
	// New Years Day
	if (m==1 && d==1) {
		objEvent = new EventObj(m,d,y, "New Years Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Martin Luther King Day, third Monday in January. 
	if (m==1 && intWeekday==1 && intWeekOfMonth==3) {
		objEvent = new EventObj(m,d,y, "M.L. King Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// President's Day, third Monday in February. 
	if (m==2 && intWeekday==1 && intWeekOfMonth==3) {
		objEvent = new EventObj(m,d,y, "Presidents Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// St. Valentines day
	if (m==2 && d==14) {
		objEvent = new EventObj(m,d,y, "Saint Valentines Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// St. Patricks day
	if (m==3 && d==17) {
		objEvent = new EventObj(m,d,y, "Saint Patricks Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Daylight Savings time begins, first Sunday in April
	if ((m==4 && intWeekday==0 && intWeekOfMonth==1 && y<2007) || (m==3 && intWeekday==0 && intWeekOfMonth==2 && y>=2007))
	{
		objEvent = new EventObj(m,d,y, "Begin Daylight Savings", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};
	
	// Mother's Day, second Sunday in May. 
	if (m==5 && intWeekday==0 && intWeekOfMonth==2) {
		objEvent = new EventObj(m,d,y, "Mothers Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	//Memorial Day, Last Monday in May. 
	if (m==5 && intWeekday==1 && blnLast==true) {
		objEvent = new EventObj(m,d,y, "Memorial Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Father's Day, third Sunday in June. 
	if (m==6 && intWeekday==0 && intWeekOfMonth==3) {
		objEvent = new EventObj(m,d,y, "Fathers Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// 4th of July
	if (m==7 && d==4) {
		objEvent = new EventObj(m,d,y, "Fourth of July", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Labor Day, first Monday in September. 
	if (m==9 && intWeekday==1 && intWeekOfMonth==1) {
		objEvent = new EventObj(m,d,y, "Labor Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Columbus Day, second Monday in October 
	if (m==10 && intWeekday==1 && intWeekOfMonth==2) {
		objEvent = new EventObj(m,d,y, "Colombus Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Daylight Savings Time ends, blnLast Sunday in October
	if ((m==10 && intWeekday==0 && blnLast==true && y<2007) || (m==11 && intWeekday==0 && intWeekOfMonth==1 && y>=2007))
	{
		objEvent = new EventObj(m,d,y, "End Daylight Savings", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Halloween
	if (m==10 && d==31) {
		objEvent = new EventObj(m,d,y, "Halloween", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Thanksgiving Day, fourth Thursday in November. 
	if (m==11 && intWeekday==4 && intWeekOfMonth==4) {
		objEvent = new EventObj(m,d,y, "Thanksgiving", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Christmas
	if (m==12 && d==25) {
		objEvent = new EventObj(m,d,y, "Christmas Day", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** Easter holidays
	// ********* ********* ********* ********* ********* ********* ********* *********


	// Easter Sunday 
	if ( dte.equalsTo(dteEaster)) {
		objEvent = new EventObj(m,d,y, "Easter Sunday", null, "scEventGreen");
		arrEvents[arrEvents.length] = objEvent;
	};

	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** Birthdays
	// ********* ********* ********* ********* ********* ********* ********* *********
		
	// Monty's Birthday
	if (m==1 && d==8) {
		objEvent = new EventObj(m,d,y, "Monty's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Amelia's Birthday
	if (m==1 && d==28) {
		objEvent = new EventObj(m,d,y, "Amelia's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Katie's Birthday
	if (m==2 && d==7) {
		objEvent = new EventObj(m,d,y, "Katie's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};	
	
	// MK's Birthday
	if (m==2 && d==7) {
		objEvent = new EventObj(m,d,y, "MK's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win's Birthday
	if (m==3 && d==7) {
		objEvent = new EventObj(m,d,y, "Win's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Alison's Birthday
	if (m==3 && d==24) {
		objEvent = new EventObj(m,d,y, "Alison's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Tom's Birthday
	if (m==3 && d==28) {
		objEvent = new EventObj(m,d,y, "Tom's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// O's Birthday
	if (m==3 && d==29) {
		objEvent = new EventObj(m,d,y, "O's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Jessica's Birthday
	if (m==4 && d==29) {
		objEvent = new EventObj(m,d,y, "Jessica's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Austin's Birthday
	if (m==5 && d==9) {
		objEvent = new EventObj(m,d,y, "Austin's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Lewis's Birthday
	if (m==6 && d==7) {
		objEvent = new EventObj(m,d,y, "Lewis's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Bill's Birthday
	if (m==6 && d==13) {
		objEvent = new EventObj(m,d,y, "Bill's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Steph's Birthday
	if (m==7 && d==14) {
		objEvent = new EventObj(m,d,y, "Steph's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Charles's Birthday
	if (m==7 && d==22) {
		objEvent = new EventObj(m,d,y, "Charles's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Harley's Birthday
	if (m==7 && d==31) {
		objEvent = new EventObj(m,d,y, "Harley's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Nat's Birthday
	if (m==8 && d==4) {
		objEvent = new EventObj(m,d,y, "Nat's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Jane's Birthday
	if (m==10 && d==5) {
		objEvent = new EventObj(m,d,y, "Jane's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Dede's Birthday
	if (m==10 && d==8) {
		objEvent = new EventObj(m,d,y, "Dede's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Jean's Birthday
	if (m==10 && d==10) {
		objEvent = new EventObj(m,d,y, "Jean's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Linda's Birthday
	if (m==10 && d==25) {
		objEvent = new EventObj(m,d,y, "Linda's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Phil's Birthday
	if (m==11 && d==18) {
		objEvent = new EventObj(m,d,y, "Phil's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Jaime's Birthday
	if (m==11 && d==19) {
		objEvent = new EventObj(m,d,y, "Jaime's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Pam's Birthday
	if (m==12 && d==28) {
		objEvent = new EventObj(m,d,y, "Pam's Birthday", null, "scEventPurple");
		arrEvents[arrEvents.length] = objEvent;
	};

	// ********* ********* ********* ********* ********* ********* ********* *********
	// *** House Events
	// ********* ********* ********* ********* ********* ********* ********* *********

	// Trust Meeting
	if (m==5 && d==26) {
		objEvent = new EventObj(m,d,y, "Trust Meeting", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==7) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==8) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};
	
	// Owen & Jaime @ Farm
	if (m==8 && d==9) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==10) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==11) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==12) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==13) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Owen & Jaime @ Farm
	if (m==8 && d==14) {
		objEvent = new EventObj(m,d,y, "Owen & Jaime @ Farm", null, "scEventORange");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==15) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==16) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==17) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==18) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==19) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};


	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==20) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};

	// Win @ Farm w/ Friends - Full House
	if (m==8 && d==21) {
		objEvent = new EventObj(m,d,y, "Win @ Farm w/ Friends - Full House", null, "scEventRed");
		arrEvents[arrEvents.length] = objEvent;
	};


	return arrEvents;
};
