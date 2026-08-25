import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import internal.GlobalVariable

/*=================================================================
 * TC04: ĐĂNG NHẬP - KIỂM TRA VALIDATION
 *=================================================================
 * Module   : Authentication - Login
 * Priority : HIGH
 * Type     : Validation / Negative Test
 * Mô tả   : Test 5 trường hợp đăng nhập không hợp lệ
 *=================================================================*/

WebUI.openBrowser('')

// ─────────────────────────────────────
// CASE A: Email đúng, mật khẩu sai
// ─────────────────────────────────────
WebUI.comment('>>> CASE A: Mật khẩu sai')
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), GlobalVariable.TEST_EMAIL)
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), 'wrong_password_999')
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Verify: Vẫn ở trang Login + hiện thông báo lỗi
WebUI.verifyTextPresent('Đăng nhập', false)
WebUI.verifyElementPresent(findTestObject('Object Repository/Page_Login/div_ErrorMessage'), GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Email hoặc mật khẩu không chính xác', false)

// ─────────────────────────────────────
// CASE B: Email không tồn tại trong hệ thống
// ─────────────────────────────────────
WebUI.comment('>>> CASE B: Email không tồn tại')
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), 'khongtontai@nowhere.com')
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), 'password123')
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Verify: Lỗi đăng nhập
WebUI.verifyTextPresent('Đăng nhập', false)
WebUI.verifyElementPresent(findTestObject('Object Repository/Page_Login/div_ErrorMessage'), GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Email hoặc mật khẩu không chính xác', false)

// ─────────────────────────────────────
// CASE C: Bỏ trống email
// ─────────────────────────────────────
WebUI.comment('>>> CASE C: Bỏ trống email')
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.clearText(findTestObject('Object Repository/Page_Login/input_Email'))
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), 'password123')
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))

// Verify: HTML5 required validation chặn → vẫn ở trang Login
WebUI.verifyTextPresent('Đăng nhập', false)

// ─────────────────────────────────────
// CASE D: Bỏ trống mật khẩu
// ─────────────────────────────────────
WebUI.comment('>>> CASE D: Bỏ trống mật khẩu')
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), GlobalVariable.TEST_EMAIL)
WebUI.clearText(findTestObject('Object Repository/Page_Login/input_Password'))
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))

// Verify: HTML5 required validation chặn → vẫn ở trang Login
WebUI.verifyTextPresent('Đăng nhập', false)

// ─────────────────────────────────────
// CASE E: Email sai format (không có @)
// ─────────────────────────────────────
WebUI.comment('>>> CASE E: Email sai format')
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), 'khong-phai-email')
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), 'password123')
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))

// Verify: HTML5 type=email validation chặn → vẫn ở trang Login
WebUI.verifyTextPresent('Đăng nhập', false)

WebUI.closeBrowser()
