 
<table width="98%" border="0" cellspacing="2" cellpadding="2" align="center">
  <tr> 
    <td align="left" width="50%" valign="middle"><span class="smalltext"> 
      <!-- BEGIN switch_user_logged_in -->
      <a href="{U_SEARCH_NEW}" >{L_SEARCH_NEW}</a><br>
      <a href="{U_SEARCH_SELF}" >{L_SEARCH_SELF}</a> 
      <!-- END switch_user_logged_in -->
      <br>
      {CURRENT_TIME}<br>
      <!-- BEGIN switch_user_logged_in -->
      {LAST_VISIT_DATE} 
      <!-- END switch_user_logged_in -->
      </span></td>
    <td align="right" width="50%" valign="bottom">
      <p><a href="{U_INDEX}" >{L_INDEX}</a><br>
      </p>
      <p><span class="smalltext">{TOTAL_POSTS}<br>
        {TOTAL_USERS}</span></p>
    </td>
  </tr>
</table>
<table cellpadding="0" cellspacing="0" border="0" width="98%" align="center">
  <tr> 
    <td class="tableborder"> 
      <table cellpadding="5" cellspacing="2" border="0" width="100%">
        <tr align="center"> 
          <td class="toprow">&nbsp;</td>
          <td width="80%" align="left" class="toprow"><b><span class="toprowtext">&nbsp;{L_FORUM}&nbsp;</span></b></td>
          <td class="toprow"><b><span class="toprowtext">&nbsp;{L_POSTS}&nbsp;</span></b></td>
          <td class="toprow"><b><span class="toprowtext">Threads</span></b></td>
          <td nowrap class="toprow"><b><span class="toprowtext">&nbsp;{L_LASTPOST}&nbsp;</span></b></td>
          <td width="20%" class="toprow"><b><span class="toprowtext">&nbsp;Moderator&nbsp;</span></b></td>
        </tr>
        <!-- BEGIN catrow -->
        <tr> 
          <td colspan="6" class="catrow"><a href="{catrow.U_VIEWCAT}" class=catlink>{catrow.CAT_DESC}</a></td>
        </tr>
        <!-- BEGIN forumrow -->
        <tr align="center"> 
          <td valign="top" class="row1" align="center"><img src="{catrow.forumrow.FORUM_FOLDER_IMG}" alt="{catrow.forumrow.L_FORUM_FOLDER_ALT}" title="{catrow.forumrow.L_FORUM_FOLDER_ALT}"></td>
          <td align="left" class="row2"><a href="{catrow.forumrow.U_VIEWFORUM}" class="forumlink">{catrow.forumrow.FORUM_NAME}</a><br>
            <span class="smalltext"> {catrow.forumrow.FORUM_DESC}<br>
            </span></td>
          <td class="row1"><span class="smalltext"><font size="2">{catrow.forumrow.POSTS}</font></span></td>
          <td class="row2"><span class="smalltext"><font size="2">{catrow.forumrow.TOPICS}</font></span></td>
          <td class="row1" align="right" nowrap> 
            <table width="100%">
              <tr> 
                <td nowrap align="right"> <span class="gensmall">{catrow.forumrow.LAST_POST}</span></td>
              </tr>
            </table>
          </td>
          <td class="row2" nowrap><span class="smalltext">{catrow.forumrow.MODERATORS}</span></td>
        </tr>
        <!-- END forumrow -->
        <!-- END catrow -->
        <tr >

          <td colspan="6" class="catrow"><a href="{U_VIEWONLINE}" class="catlink">{L_WHO_IS_ONLINE}</a></td>
        </tr>
        <tr>
                <td rowspan="2" class="row1" align="center" valign="middle">
                <img src="templates/phpXP2/images/whosonline.gif">
	        
        </td>
          <td colspan="5" class="row2"> <span class="smalltext">{TOTAL_USERS_ONLINE}
            &nbsp; [ <b>{L_WHOSONLINE_ADMIN}</b> ] &nbsp; [ <b>{L_WHOSONLINE_MOD}</b> 
            ]<br>
            {LOGGED_IN_USER_LIST}<br>
            {RECORD_USERS}
            </span></td>
        </tr>
        <tr> 
          <td colspan="6" class="row1"> <span class="smalltext"> 

            {NEWEST_USER} </span></td>
        </tr>
        <!-- BEGIN switch_user_logged_in -->
        <tr> 
          <td colspan="6" class="catrow">Private Messages</td>
        </tr>
        <tr align="center" valign="middle"> 
          <td class="row1"> <img src="templates/phpXP2/images/folder_new_big.gif"> 
          </td>
          <td colspan="5" class="row2" align="left"> 
            <p><span class="smalltext">{CURRENT_TIME}</span><span class="smalltext"><a href="{U_PRIVATEMSGS}" class="smalltext"><br>
              {PRIVATE_MESSAGE_INFO}</a></span></p>
          </td>
        </tr>
        <!-- END switch_user_logged_in -->
      </table>
    </td>
  </tr>
</table>
<table width="98%" cellspacing="0" border="0" align="center" cellpadding="2">
  <tr> 
    <td align="left"><a href="{U_MARK_READ}" >{L_MARK_FORUMS_READ}</a></td>
    <td align="right" width="50%"><span class="smalltext"> </span><span class="smalltext"> 
      <a href="{U_LOGIN_LOGOUT}" >{L_LOGIN_LOGOUT}</a> | {S_TIMEZONE}</span></td>
  </tr>
  <tr>
    <td align="center">&nbsp; </td>
    <td align="right" width="50%"> 
      <!-- BEGIN switch_user_logged_out -->
      <table border="0" cellpadding="2" cellspacing="0">
        <form method="post" action="{S_LOGIN_ACTION}">
          <tr> 
            <td nowrap><span class="smalltext">Login with username and password:</span></td>
          </tr>
          <tr> 
            <td nowrap align="center"> 
              <input class="post" type="text" name="username" size="10">
              <input class="post" type="password" name="password" size="10">
              <b>Auto Login?</b> 
              <input class="text" type="checkbox" name="autologin" value="ON">
              <input type="submit"  name="login" value="{L_LOGIN}">
              <br>
            </td>
          </tr>
        </form>
      </table>
      <!-- END switch_user_logged_out -->
    </td>
  </tr>
</table>
<table cellspacing="3" border="0" align="center" cellpadding="0">
  <tr> 
    <td width="20" align="center"><img src="templates/phpXP2/images/folder_new_big.gif" alt="{L_NEW_POSTS}"/></td>
    <td><span class="smalltext">{L_NEW_POSTS}</span></td>
    <td>&nbsp;&nbsp;</td>
    <td width="20" align="center"><img src="templates/phpXP2/images/folder_big.gif" alt="{L_NO_NEW_POSTS}"></td>
    <td><span class="smalltext">{L_NO_NEW_POSTS}</span></td>
    <td>&nbsp;&nbsp;</td>
    <td width="20" align="center"><img src="templates/phpXP2/images/folder_locked_big.gif" alt="{L_FORUM_LOCKED}"></td>
    <td><span class="smalltext">A Closed Forum</span></td>
  </tr>
</table>
<p><br>
</p>