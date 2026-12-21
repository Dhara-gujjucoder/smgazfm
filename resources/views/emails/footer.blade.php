<tr style="margin-top:10px;display: block;">
               <td style="color: #000000;">
                  <table width="100%" cellpadding="0" cellspacing="0" style="border: none;">
                     <tr>
                        <td>
                           <table width="100%" cellpadding="0" cellspacing="0" style="border: none; font-size: 12px;">
                              <tr>
                                 <td style="text-align:left;font-size: 14px; color:#494747;width: 100%;">
                                    @php
                                       $footermessage = get_email_cred_settings()->footer_message;
                                       $footermessage = str_replace('[company_name]', get_general_settings()->company_name, $footermessage);
                                    @endphp
                                    <p style="margin-bottom: 0px;margin-top: 0px;line-height: 20px;text-align: center;padding-bottom: 20px;padding-top: 20px;border-top: 1px solid #ddd;">{!! $footermessage !!}</p>

                                 </td>
                              </tr>
                           </table>
                        </td>
                     </tr>
                     <tr style="">
                        <td><div style="background-color: #ddd; padding: 15px; text-align: center; color: #000; gap: 10px; font-size: 14px; font-style: normal;">{!! get_email_cred_settings()->copyright_message !!}</div></td>
                     </tr>
                  </table>
               </td>
            </tr>
         </tbody>
      </table>
   </body>
</html>