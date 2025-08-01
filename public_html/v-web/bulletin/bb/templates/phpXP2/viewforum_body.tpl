 
<form method="post" action="{S_POST_DAYS_ACTION}">
  <table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
    <tr> 
      <td valign="top" width="50%"><img src="templates/phpXP2/images/folder_new.gif" border="0" align="absmiddle"> 
        <span class="largetext"><a href="index.php" ><b>{SITENAME}</b></a> &gt; 
        <a href="{U_INDEX}" ><b>Forum Index </b></a> > <a  href="{REQUEST_URI}"><b>{FORUM_NAME}</b></a></span><br>
        <br>
        (Moderated by:<b><span class="smalltext"> {MODERATORS}</span></b>)<br>
        <b><span class="smalltext">{PAGINATION} </span></b><b><span class="smalltext"> 
        </span></b><span class="smalltext"><b>{LOGGED_IN_USER_LIST}</b></span><br>
      </td>
      <td valign="bottom" align="right" width="50%"><a href="{U_POST_NEW_TOPIC}"><img src="{POST_IMG}" border="0" alt="{L_POST_NEW_TOPIC}"><br>
        <span class="smalltext"></span></a><span class="smalltext"><a href="{U_MARK_READ}">{L_MARK_TOPICS_READ}<br>
        </a></span><br>
      </td>
    </tr>
  </table>
  <table cellpadding="0" cellspacing="0" border="0" width="98%" align="center">
    <tr> 
      <td class="tableborder"> 
        <table cellpadding="5" cellspacing="2" border="0"  width="100%">
          <tr align="center"> 
            <td align="center" nowrap colspan="2" class="catrow" valign="middle">Thread</td>
            <td nowrap class="catrow" valign="middle"><span class="catrowtext">&nbsp;Thread 
              Starter&nbsp;</span></td>
            <td nowrap class="catrow" valign="middle"><span class="catrowtext">&nbsp;{L_REPLIES}&nbsp;</span></td>
            <td nowrap class="catrow" valign="middle"><span class="catrowtext">&nbsp;{L_VIEWS}&nbsp;</span></td>
            <td nowrap class="catrow" valign="middle"><span class="catrowtext">&nbsp;{L_LASTPOST}&nbsp;</span></td>
          </tr>
          <!-- BEGIN topicrow -->
          <tr align="center"> 
            <td class="row1" valign="middle"><img src="{topicrow.TOPIC_FOLDER_IMG}" alt="{topicrow.L_TOPIC_FOLDER_ALT}" title="{topicrow.L_TOPIC_FOLDER_ALT}"></td>
            <td align="left" class="row2" width="100%"><span class="smalltext">{topicrow.NEWEST_POST_IMG}{topicrow.TOPIC_TYPE}<a href="{topicrow.U_VIEW_TOPIC}" class="topiclink">{topicrow.TOPIC_TITLE}</a></span><span class="smalltext"><br>
              {topicrow.GOTO_PAGE}</span></td>
            <td nowrap class="row1"><span class="smalltext">{topicrow.TOPIC_AUTHOR}</span></td>
            <td class="row2" nowrap><span class="mediumtext">{topicrow.REPLIES}</span></td>
            <td class="row1" nowrap><span class="mediumtext">{topicrow.VIEWS}</span></td>
            <td class="row2" align="right" nowrap><span class="smalltext">{topicrow.LAST_POST_TIME}<br>{topicrow.LAST_POST_AUTHOR} {topicrow.LAST_POST_IMG}</span></td>
          </tr>
          <!-- END topicrow -->
          <!-- BEGIN switch_no_topics -->
          <tr align="center"> 
            <td colspan="6" class="row1"><span class="smalltext">
            There have been no posts in this forum.
            </span></td>
          </tr>
          <!-- END switch_no_topics -->
          <tr> 
            <td width="100%" colspan="6" align="center" class="toprow"> 
              <table border="0" cellspacing="0" cellpadding="2">
                <tr align="center" valign="middle"> 
                  <td><span class="toprowtext">{L_DISPLAY_TOPICS}:</span></td>
                  <td>&nbsp;{S_SELECT_TOPIC_DAYS}&nbsp;</td>
                  <td><span class="toprowtext"> 
                    <input type="image" src="templates/phpXP2/images/gobutton.gif" border="0" align="absmiddle" name="image">
                    </span></td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
    <tr valign="top"> 
      <td><a href="{U_POST_NEW_TOPIC}"><br>
        <img src="{POST_IMG}" border="0" alt="{L_POST_NEW_TOPIC}"></a><br>
        <span class="smalltext"><a href="{U_MARK_READ}">{L_MARK_TOPICS_READ}</a></span></td>
      <td align="right"><span class="smalltext">{PAGE_NUMBER}<br>
        </span><span class="smalltext">{PAGINATION}</span><span class="smalltext"><br>
        {S_TIMEZONE} </span></td>
    </tr>
  </table>
  </form><br>
  <table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
    <tr valign="bottom"> 
      <td> 
        <table cellpadding="0" cellspacing="0" border="0">
          <tr> 
            <td>
              {JUMPBOX} </td>
          </tr>
        </table>
      </td>
      <td align="right">&nbsp; </td>
    </tr>
  </table>

<table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
  <tr valign="bottom"> 
    <td align="left"><span class="smalltext"><b>Forum Rules:<br>
      </b></span> 
      <table cellpadding="0" cellspacing="0" border="0" align="left">
        <tr> 
          <td class="tableborder"> 
            <table cellpadding="5" cellspacing="2" border="0" align="left">
              <tr> 
                <td class="row1"><span class="smalltext">{S_AUTH_LIST}</span> 
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
    <td align="right" valign="top"><br><table cellpadding="2" cellspacing="0" border="0" width="98%"  align="center">
  <tr> 
    <td>
      <table border="0" cellspacing="2" cellpadding="2" align="center">
        <tr> 
          <td nowrap>(&nbsp;<img src="templates/phpXP2/images/folder_new.gif" alt="{L_NEW_POSTS}" align="absmiddle" >&nbsp;{L_NEW_POSTS}&nbsp;&nbsp;)</td>
          <td nowrap>( <img src="templates/phpXP2/images/folder_new_hot.gif" alt="{L_NEW_POSTS_HOT}" align="absmiddle" >&nbsp;{L_NEW_POSTS_HOT} 
            )&nbsp;&nbsp;</td>
          <td nowrap>( <img src="templates/phpXP2/images/folder_locked.gif" alt="{L_NO_NEW_POSTS_TOPIC_LOCKED}" align="absmiddle" >&nbsp;Closed 
            thread )</td>
        </tr>
        <tr> 
          <td nowrap>(&nbsp;<img src="templates/phpXP2/images/folder.gif" alt="{L_NO_NEW_POSTS}" align="absmiddle" >&nbsp;{L_NO_NEW_POSTS}&nbsp;)&nbsp;</td>
          <td nowrap colspan="2">( <img src="templates/phpXP2/images/folder_hot.gif" alt="{L_NO_NEW_POSTS_HOT}" align="absmiddle" >&nbsp;{L_NO_NEW_POSTS_HOT} 
            )&nbsp;&nbsp;</td>
        </tr>
      </table>
    </td>
  </tr>
  <tr> </tr>
</table></td>
  </tr>
</table>
