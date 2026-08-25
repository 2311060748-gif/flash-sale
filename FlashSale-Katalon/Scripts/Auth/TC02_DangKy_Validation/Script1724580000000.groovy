import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import internal.GlobalVariable

/*=================================================================
 * TC02: ĐĂNG KÝ - KIỂM TRA VALIDATION
 *=================================================================
 * Module   : Authentication - Register
 * Priority : MEDIUM
 * Type     : Validation Test
 * Mô tả   : Test 5 trường hợp validation lỗi khi đăng ký
 *=================================================================*/

WebUI.openBrowser('')

// ─────────────────────────────────────
// CASE A: Email đã tồn tại trong hệ thống
// ─────────────────────────────────────
WebUI.comment('>>> CASE A: Đăng ký email đã tồn tại')

// Đăng ký lần 1 (tạo tài khoản mới)
String duplicateEmail = 'duplicate_' + System.currentTimeMillis() + '@test.com'
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), 'User Lần 1')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), duplicateEmail)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), GlobalVariable.TEST_PASSWORD)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), GlobalVariable.TEST_PASSWORD)
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Đăng xuất
WebUI.click(findTestObject('Object Repository/Page_FlashSale/btn_DangXuat'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Đăng ký lần 2 cùng email → phải báo lỗi
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), 'User Lần 2')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), duplicateEmail)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), GlobalVariable.TEST_PASSWORD)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), GlobalVariable.TEST_PASSWORD)
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Verify: Hiển thị lỗi validation email đã tồn tại
WebUI.verifyElementPresent(findTestObject('Object Repository/Page_Register/div_ErrorMessage'), GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Tạo tài khoản', false) // Vẫn ở trang đăng ký

// ─────────────────────────────────────
// CASE B: Mật khẩu xác nhận không khớp
// ─────────────────────────────────────
WebUI.comment('>>> CASE B: Mật khẩu xác nhận không khớp')
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

String emailB = 'caseB_' + System.currentTimeMillis() + '@test.com'
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), 'User Case B')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), emailB)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), 'password123')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), 'wrongconfirm456')
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Verify: Hiển thị lỗi validation
WebUI.verifyElementPresent(findTestObject('Object Repository/Page_Register/div_ErrorMessage'), GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Tạo tài khoản', false)

// ─────────────────────────────────────
// CASE C: Mật khẩu quá ngắn (< 8 ký tự)
// ─────────────────────────────────────
WebUI.comment('>>> CASE C: Mật khẩu quá ngắn')
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

String emailC = 'caseC_' + System.currentTimeMillis() + '@test.com'
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), 'User Case C')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), emailC)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), '123')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), '123')
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))

// Verify: HTML5 minlength=8 validation chặn hoặc server-side validation
// Vẫn ở trang đăng ký
WebUI.verifyTextPresent('Tạo tài khoản', false)

// ─────────────────────────────────────
// CASE D: Email sai format
// ─────────────────────────────────────
WebUI.comment('>>> CASE D: Email không đúng format')
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), 'User Case D')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), 'khong-phai-email')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), 'password123')
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), 'password123')
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))

// Verify: HTML5 type=email validation chặn → vẫn ở trang đăng ký
WebUI.verifyTextPresent('Tạo tài khoản', false)

// ─────────────────────────────────────
// CASE E: Bỏ trống tất cả trường
// ─────────────────────────────────────
WebUI.comment('>>> CASE E: Bỏ trống toàn bộ')
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))

// Verify: HTML5 required validation chặn → vẫn ở trang đăng ký
WebUI.verifyTextPresent('Tạo tài khoản', false)

WebUI.closeBrowser()
