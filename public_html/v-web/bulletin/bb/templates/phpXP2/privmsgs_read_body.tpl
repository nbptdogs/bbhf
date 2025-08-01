
<table cellspacing="2" cellpadding="2" border="0" align="center">
  <tr> 
	<td valign="middle">{INBOX_IMG}</td>
	<td valign="middle"><span class="catrowtext">{INBOX}&nbsp;&nbsp;</span></td>
	<td valign="middle">{SENTBOX_IMG}</td>
	<td valign="middle"><span class="catrowtext">{SENTBOX}&nbsp;&nbsp;</span></td>
	<td valign="middle">{OUTBOX_IMG}</td>
	<td valign="middle"><span class="catrowtext">{OUTBOX}&nbsp;&nbsp;</span></td>
	<td valign="middle">{SAVEBOX_IMG}</td>
	<td valign="middle"><span class="catrowtext">{SAVEBOX}</span></td>
  </tr>
</table>

<br clear="all">

<form method="post" action="{S_PRIVMSGS_ACTION}">
<table width="98%" cellspacing="2" cellpadding="2" border="0" align="center">
  <tr>
	  <td align="right" valign="middle">{REPLY_PM_IMG}</td>
  </tr>
</table>

<table cellpadding="0" cellspacing="0" border="0" width="98%" align="center">
  <tr> 
    <td class="tableborder">


<table border="0" cellpadding="5" cellspacing="2" width="100%" class="forumline">
	<tr> 
	  <td colspan="3" class="toprow" nowrap="nowrap">{BOX_NAME} - {L_MESSAGE}</td>
	</tr>
	<tr> 
	  <td class="row2"><span class="mediumtext">{L_FROM}:</span></td>
	  <td width="100%" class="row2" colspan="2"><span class="mediumtext">{MESSAGE_FROM}</span></td>
	</tr>
	<tr> 
	  <td class="row2"><span class="mediumtext">{L_TO}:</span></td>
	  <td width="100%" class="row2" colspan="2"><span class="mediumtext">{MESSAGE_TO}</span></td>
	</tr>
	<tr> 
	  <td class="row2"><span class="mediumtext">{L_POSTED}:</span></td>
	  <td width="100%" class="row2" colspan="2"><span class="mediumtext">{POST_DATE}</span></td>
	</tr>
	<tr> 
	  <td class="row2"><span class="mediumtext">{L_SUBJECT}:</span></td>
	  <td width="100%" class="row2"><span class="mediumtext">{POST_SUBJECT}</span></td>
	  <td nowrap class="row2" align="right"> {QUOTE_PM_IMG} {EDIT_PM_IMG}</td>
	</tr>
	<tr> 
	  <td valign="top" colspan="3" class="row1"><span class="mediumtext">{MESSAGE}</span></td>
	</tr>
	<tr> 
	  <td width="78%" height="28" valign="bottom" colspan="3" class="row1"> 
		<table cellspacing="0" cellpadding="0" border="0" height="18">
		  <tr> 
			<td valign="middle" nowrap="nowrap">{PROFILE_IMG} {PM_IMG} {EMAIL_IMG} 
			  {WWW_IMG} {AIM_IMG} {YIM_IMG} {MSN_IMG}</td><td>&nbsp;</td><td valign="top" nowrap="nowrap">{ICQ_IMG}</td>
		  </tr>
		</table>
	  </td>
	</tr>
	<tr>
	  <td class="catrow" colspan="3" align="right"> {S_HIDDEN_FIELDS} 
		<input type="submit" name="save" value="{L_SAVE_MSG}" >
		&nbsp; 
		<input type="submit" name="delete" value="{L_DELETE_MSG}" >
	  </td>
	</tr>
  </table>

  </td>
	</tr>
  </table>
    <table width="98%" align="center" cellspacing="2" border="0" align="center" cellpadding="2">
  	<tr> 
  	  <td>{REPLY_PM_IMG}</td>
  	  <td align="right" valign="top"><span class="mediumtextsmall">{S_TIMEZONE}</span></td>
  	</tr>
  </table>
</form>

<table width="98%" cellspacing="2" border="0" align="center" cellpadding="2">
  <tr> 
	<td valign="top" align="right"><span class="mediumtextsmall">{JUMPBOX}</span></td>
  </tr>
</table>
