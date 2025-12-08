<table cellpadding='0' cellspacing='0' width='598px' style='border:1px solid #253f87;'>
	<tr>
		<td> 
			<img src='<?php echo site_url('assets/images/email_top.png');?>'>
		</td>
	</tr>
	<tr>
		<td style='border-top:1px solid #788791; min-height:500px; padding:10px;'>
			<table cellpadding='0' cellspacing='0' border=0 width='100%' align='center' style= 'font-family:Arial, Helvetica, sans-serif; font-size:14px;'>
				<tr align=left>
					<td>
						<table cellpadding='0' cellspacing='0' border=0 width='100%' style= 'font-family:Arial, Helvetica, sans-serif; font-size:14px;'>
							<tr>
								<td height=30 colspan=2 style='font-size:16px;'><b><?php echo isset($_POST['heading_V']) ? htmlspecialchars($_POST['heading_V']) : 'Contact Details';?> </b></td>
							</tr>
							<?php
							$post = isset($_POST) && is_array($_POST) ? $_POST : array();
							// Blacklist internal fields we don't want to show in the email
							$blacklist = array('field_name','recaptchaResponse','csrftokan','csrf_test_name','submit');

							// Render Name row combining first and last name if present
							$first = isset($post['txtfname']) ? trim($post['txtfname']) : '';
							$last = isset($post['txtlname']) ? trim($post['txtlname']) : '';
							if ($first !== '' || $last !== '') {
								$nameLabel = isset($post['txtfname_V']) ? $post['txtfname_V'] : 'Name';
								$nameDisplay = trim($first . ' ' . $last);
								if ($nameDisplay === '') $nameDisplay = '--';
								?>
								<tr>
									<td align=left height=30 width="150px"><b><?php echo htmlspecialchars($nameLabel); ?> :</b></td>
									<td align=left><?php echo htmlspecialchars($nameDisplay); ?></td>
								</tr>
								<?php
							}

							foreach($post as $key => $value)
							{
								// skip label helper entries (keys ending with _V) and blacklisted keys
								if (substr($key, -2) === '_V') continue;
								if (in_array($key, $blacklist)) continue;
								// already rendered first/last name
								if ($key === 'txtfname' || $key === 'txtlname') continue;

								$labelKey = $key . '_V';
								$label = isset($post[$labelKey]) ? $post[$labelKey] : ucwords(str_replace(array('_','-'), ' ', $key));
								if (isset($value) && $value !== '') {
									if (is_array($value)) {
										$display = htmlspecialchars(implode(', ', $value));
									} else {
										$display = htmlspecialchars((string)$value);
									}
								} else {
									$display = '--';
								}
								?>
								<tr>
									<td align=left height=30 width="150px"><b><?php echo $label; ?> :</b></td>
									<td align=left><?php echo $display; ?></td>
								</tr>
							<?php
							}
							?>
						</table>
					</td>
				</tr>
				<tr><td>&nbsp;</td></tr>
			</table>
		</td>
	</tr>
	<tr>
			<td style='background: #fff none repeat scroll 0 0; border-top:1px solid #000; line-height: 16px;  padding: 10px; color:#000; font-family:Arial; font-size:12px; text-align:center;'>
			Copyright &copy; <?=date('Y')?> <?php echo isset($post['footer_V']) ? htmlspecialchars($post['footer_V']) : ''; ?>
			</td>
	</tr>
</table>