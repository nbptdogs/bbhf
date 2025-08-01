 <table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
  <tr> 
    <td valign="top"><img src="templates/phpXP2/images/folder_new.gif" border="0" align="absmiddle"> 
      <span class="largetext"><a href="index.php" ><b>{SITENAME} 
      Forum Index</b></a></span></td>
  </tr>
</table>
 <table cellpadding="0" cellspacing="0" border="0" width="98%" align="center">
  <tr> 
    <td class="tableborder">
      <table width="100%" cellpadding="5" cellspacing="2" border="0" class="forumline">
        <tr align="center"> 
          <td width="35%" class="toprow"><span class="toprow">&nbsp;{L_USERNAME}&nbsp;</span></td>
	      <td width="25%" class="toprow"><span class="toprow">&nbsp;{L_LAST_UPDATE}&nbsp;</span></td>
	      <td width="40%" class="toprow"><span class="toprow">&nbsp;{L_FORUM_LOCATION}&nbsp;</span></td>
  </tr>
  <tr> 
	      <td class="catrow" colspan="3"><span class="catrowtext"><b>{TOTAL_REGISTERED_USERS_ONLINE}</b></span></td>
  </tr>
  <!-- BEGIN reg_user_row -->
  <tr> 
	<td width="35%" class="row1">&nbsp;<span class="mediumtext"><a href="{reg_user_row.U_USER_PROFILE}" >{reg_user_row.USERNAME}</a></span>&nbsp;</td>
	<td width="25%" align="center" nowrap class="row2">&nbsp;<span class="mediumtext">{reg_user_row.LASTUPDATE}</span>&nbsp;</td>
	<td width="40%" class="row1">&nbsp;<span class="mediumtext"><a href="{reg_user_row.U_FORUM_LOCATION}" >{reg_user_row.FORUM_LOCATION}</a></span>&nbsp;</td>
  </tr>
  <!-- END reg_user_row -->

  <tr> 
	      <td class="catrow" colspan="3"><span class="catrow"><b>{TOTAL_GUEST_USERS_ONLINE}</b></span></td>
  </tr>
  <!-- BEGIN guest_user_row -->
  <tr> 
	<td width="35%" class="row1">&nbsp;<span class="mediumtext">{guest_user_row.USERNAME}</span>&nbsp;</td>
	<td width="25%" align="center" nowrap class="row2">&nbsp;<span class="mediumtext">{guest_user_row.LASTUPDATE}</span>&nbsp;</td>
	<td width="40%" class="row1">&nbsp;<span class="mediumtext"><a href="{guest_user_row.U_FORUM_LOCATION}" >{guest_user_row.FORUM_LOCATION}</a></span>&nbsp;</td>
  </tr>
  <!-- END guest_user_row -->
</table>
</td>
</tr>
</table>
<table width="98%" cellspacing="2" border="0" align="center" cellpadding="2">
  <tr> 
	<td align="left" valign="top"><span class="smalltext">{L_ONLINE_EXPLAIN}</span></td>
	<td align="right" valign="top"><span class="smalltext">{S_TIMEZONE}</span></td>
  </tr>
</table>

<table width="98%" cellspacing="2" border="0" align="center">
  <tr> 
	<td valign="top" align="right">{JUMPBOX}</td>
  </tr>
</table>

