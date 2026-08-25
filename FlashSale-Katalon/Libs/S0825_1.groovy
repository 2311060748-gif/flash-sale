import com.kms.katalon.core.logging.KeywordLogger
import com.kms.katalon.core.exception.StepFailedException
import com.kms.katalon.core.reporting.ReportUtil
import com.kms.katalon.core.main.TestCaseMain
import com.kms.katalon.core.testdata.TestDataColumn
import com.kms.katalon.core.testcase.TestCaseBinding
import com.kms.katalon.core.driver.internal.DriverCleanerCollector
import com.kms.katalon.core.model.FailureHandling
import com.kms.katalon.core.configuration.RunConfiguration
import static com.kms.katalon.core.testcase.TestCaseFactory.findTestCase
import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import static com.kms.katalon.core.testdata.TestDataFactory.findTestData


import com.katalon.execution.application.ExecutionMain

Map<String, String> suiteProperties = new HashMap<String, String>();

suiteProperties.put('rerunTestFailImmediately', 'false')
suiteProperties.put('retryCount', '0')
suiteProperties.put('name', 'TS_Auth_DangKy_DangNhap')
suiteProperties.put('description', 'Test Suite ch\u1EA1y to\u00E0n b\u1ED9 ch\u1EE9c n\u0103ng \u0110\u0103ng k\u00FD, \u0110\u0103ng nh\u1EADp, \u0110\u0103ng xu\u1EA5t. Ch\u1EA1y theo th\u1EE9 t\u1EF1: \u0110\u0103ng k\u00FD \u2192 Validation \u0110\u0103ng k\u00FD \u2192 \u0110\u0103ng nh\u1EADp \u2192 Validation \u0110\u0103ng nh\u1EADp \u2192 \u0110\u0103ng xu\u1EA5t.')
suiteProperties.put('id', 'Test Suites/TS_Auth_DangKy_DangNhap')
 

DriverCleanerCollector.getInstance().addDriverCleaner(new com.kms.katalon.core.webui.contribution.WebUiDriverCleaner())
DriverCleanerCollector.getInstance().addDriverCleaner(new com.kms.katalon.core.mobile.contribution.MobileDriverCleaner())
DriverCleanerCollector.getInstance().addDriverCleaner(new com.kms.katalon.core.cucumber.keyword.internal.CucumberDriverCleaner())
DriverCleanerCollector.getInstance().addDriverCleaner(new com.kms.katalon.core.windows.keyword.contribution.WindowsDriverCleaner())
DriverCleanerCollector.getInstance().addDriverCleaner(new com.kms.katalon.core.testng.keyword.internal.TestNGDriverCleaner())



RunConfiguration.setExecutionSettingFile("C:\\xampp\\htdocs\\flash-sale\\FlashSale-Katalon\\Reports\\20260825_195347\\TS_Auth_DangKy_DangNhap\\20260825_195347\\execution.properties")

TestCaseMain.beforeStart()

new ExecutionMain().init();

TestCaseMain.startTestSuite('Test Suites/TS_Auth_DangKy_DangNhap', suiteProperties, new File("C:\\xampp\\htdocs\\flash-sale\\FlashSale-Katalon\\Reports\\20260825_195347\\TS_Auth_DangKy_DangNhap\\20260825_195347\\testCaseBinding"))
